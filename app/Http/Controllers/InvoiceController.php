<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Invoice;
use App\Models\Product; // Anda meng-import ini, pastikan modelnya ada jika digunakan
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Menampilkan halaman histori dari semua invoice.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status_gabungan = $request->input('status_gabungan');
        $jenis = $request->input('jenis') ?? $request->input('tipe_invoice');

        $isAdmin = auth()->check() && auth()->user()->role === 'admin';

        $query = Invoice::with(['offer.items']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_klien', 'like', '%' . $search . '%')
                    ->orWhere('no_invoice', 'like', '%' . $search . '%')
                    ->orWhereHas('offer', function ($o) use ($search) {
                        $o->where('nama_klien', 'like', '%' . $search . '%')
                          ->orWhere('id', $search);
                    });
            });
        }

        if ($jenis) {
            if ($jenis === 'produk') {
                $query->whereHas('offer', function ($q) {
                    $q->where('jenis_penawaran', 'produk');
                });
            } elseif ($jenis === 'proyek') {
                $query->whereHas('offer', function ($q) {
                    $q->where('jenis_penawaran', 'proyek')
                      ->orWhere('jenis_penawaran', 'jasa')
                      ->orWhereNull('jenis_penawaran');
                });
            }
        }

        if ($status_gabungan) {
            if ($status_gabungan === 'merge') {
                $query->where('status', 'merge');
            } elseif ($status_gabungan === 'single') {
                $query->where(function ($q) {
                    $q->where('status', 'single')
                      ->orWhereNull('status');
                });
            }
        }

        // Untuk non-admin (Driver & Staff Gudang): invoice ber-flag persiapan muncul paling atas
        if (!$isAdmin) {
            $query->orderByRaw('is_persiapan DESC, persiapan_at DESC, COALESCE(edited_at, created_at) DESC, id DESC');
            $invoices = $query->paginate(15);
        } else {
            $invoices = $query->orderByRaw('COALESCE(edited_at, created_at) DESC, id DESC')->paginate(15);
        }

        // Hitung total invoice yang belum dikonfirmasi (untuk badge notifikasi)
        $persiapanCount = Invoice::where('is_persiapan', true)
            ->whereNull('persiapan_confirmed_at')
            ->count();

        // Ambil semua nama produk yang terdaftar di master data harga produk (lowercase)
        $registeredProductNames = Product::pluck('nama_produk')->map(fn($p) => strtolower(trim($p)))->toArray();

        return view('invoice.histori', [
            'invoices'                => $invoices,
            'search'                  => $search ?? '',
            'status_gabungan'         => $status_gabungan ?? '',
            'jenis'                   => $jenis ?? '',
            'persiapanCount'          => $persiapanCount,
            'registeredProductNames'  => $registeredProductNames,
        ]);
    }

    /**
     * Menampilkan form untuk membuat invoice baru (dari nol).
     */
    public function create()
    {
        return view('invoice.create');
    }

    /**
     * Menampilkan form invoice baru, dengan data yang ditarik dari Penawaran.
     */
    public function createFromOffer(Offer $offer)
    {
        $offer->load(['items', 'jasaItems', 'invoices:id,offer_id,no_invoice']);
        return view('invoice.create_from_offer', [
            'offer' => $offer
        ]);
    }

    /**
     * Menyimpan invoice baru yang dibuat dari penawaran.
     */

    public function print($id)
    {
        $invoice = \App\Models\Invoice::with(['offer.items', 'offer.jasaItems', 'additions', 'payments', 'mergedItems'])->findOrFail($id);

        if ($invoice->status === 'merge') {
            return view('invoice.print_merged', compact('invoice'));
        }

        // Jika invoice adalah produk, cetak format satu kesatuan invoice & surat jalan
        if ($invoice->jenis === 'produk') {
            return view('invoice.print_surat_jalan', compact('invoice'));
        }

        // Untuk invoice proyek, cetak dokumen invoice proyek saja
        return view('invoice.print', compact('invoice'));
    }

    public function printSuratJalan($id)
    {
        // Alihkan langsung ke print invoice
        return redirect()->route('invoice.print', $id);
    }

    public function storeFromOffer(Request $request)
    {
        // Validasi data dasar
        $request->validate([
            'offer_id' => 'required|exists:offers,id',
        ]);

        $offer = Offer::find($request->offer_id);

        // --- Kalkulasi Total di Backend ---
        $total_penawaran = $offer->total_keseluruhan;
        $total_tambahan = 0;
        $total_dp = 0;
        $diskon = $request->diskon ?? 0;

        if ($request->has('pekerjaan')) {
            foreach ($request->pekerjaan as $item) {
                $total_tambahan += $item['harga'] ?? 0;
            }
        }
        if ($request->has('dp')) {
            foreach ($request->dp as $item) {
                $total_dp += $item['jumlah'] ?? 0;
            }
        }

        $grand_total = ($total_penawaran + $total_tambahan) - $diskon;
        $sisa_pembayaran = $grand_total - $total_dp;
        // --- Akhir Kalkulasi ---

        // 1. Simpan data ke tabel 'invoices'
        $invoice = Invoice::create([
            'offer_id' => $offer->id,
            'status' => 'single',
            'no_invoice' => $request->no_invoice ?? 'INV-' . date('Ymd') . '-' . $offer->id,
            'nama_klien' => $offer->nama_klien,
            'catatan_tambahan' => $request->catatan_tambahan,
            'total_penawaran' => $total_penawaran,
            'total_tambahan' => $total_tambahan,
            'diskon' => $diskon,
            'grand_total' => $grand_total,
            'total_dp' => $total_dp,
            'sisa_pembayaran' => $sisa_pembayaran,
            'edited_at' => now(),
        ]);

        // 2. Simpan data ke tabel 'invoice_additions'
        if ($request->has('pekerjaan')) {
            foreach ($request->pekerjaan as $itemData) {
                if (!empty($itemData['nama'])) {
                    $invoice->additions()->create([
                        'nama_pekerjaan' => $itemData['nama'],
                        'harga' => $itemData['harga'] ?? 0,
                    ]);
                }
            }
        }

        // 3. Simpan data ke tabel 'invoice_payments'
        if ($request->has('dp')) {
            foreach ($request->dp as $itemData) {
                if (!empty($itemData['keterangan'])) {
                    $invoice->payments()->create([
                        'keterangan' => $itemData['keterangan'],
                        'jumlah' => $itemData['jumlah'] ?? 0,
                    ]);
                }
            }
        }

        // Alihkan ke halaman histori invoice dengan pesan sukses
        return redirect()->route('invoice.histori')->with('success', 'Invoice baru berhasil dibuat!');
    }

    /**
     * Menampilkan detail invoice.
     */
    public function show(Invoice $invoice)
    {
        // Load semua relasi yang dibutuhkan untuk 'show.blade.php'
        $invoice->load(['offer.items', 'offer.jasaItems', 'additions', 'payments', 'mergedItems']);

        if ($invoice->status === 'merge') {
            return view('invoice.show_merged', compact('invoice'));
        }

        // Jika invoice adalah produk, gunakan tampilan kesatuan Invoice & Surat Jalan
        if ($invoice->jenis === 'produk') {
            return view('invoice.print_surat_jalan', compact('invoice'));
        }

        return view('invoice.show', compact('invoice'));
    }

    /**
     * Menampilkan form untuk mengedit invoice.
     */
    public function edit(Invoice $invoice)
    {
        // Load relasi yang sama untuk form edit
        $invoice->load(['offer.items', 'offer.jasaItems', 'additions', 'payments', 'mergedItems']);

        if ($invoice->status === 'merge') {
            return view('invoice.edit_merged', compact('invoice'));
        }

        // Mengarahkan ke view edit biasa
        return view('invoice.edit', compact('invoice'));
    }

    /**
     * Memperbarui data invoice di database.
     */
    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->status === 'merge') {
            $request->validate([
                'nama_klien' => 'required|string|max:255',
                'no_invoice' => 'required|string|max:255',
                'diskon' => 'nullable|numeric|min:0',
                'pekerjaan.*.nama' => 'nullable|string',
                'pekerjaan.*.harga' => 'nullable|numeric|min:0',
                'dp.*.keterangan' => 'nullable|string',
                'dp.*.jumlah' => 'nullable|numeric|min:0',
                'merged_items.*.date' => 'required|date',
                'merged_items.*.due_date' => 'required|date',
                'merged_items.*.invoice_no' => 'required|string',
                'merged_items.*.keterangan' => 'nullable|string',
                'merged_items.*.debit' => 'required|numeric',
            ]);

            $totalPenawaran = 0;
            if ($request->has('merged_items')) {
                foreach ($request->merged_items as $mItem) {
                    $totalPenawaran += $mItem['debit'] ?? 0;
                }
            } else {
                $totalPenawaran = $invoice->total_penawaran;
            }

            $totalTambahan = 0;
            $totalDp = 0;
            $diskon = $request->diskon ?? 0;

            if ($request->has('pekerjaan')) {
                foreach ($request->pekerjaan as $item) {
                    $totalTambahan += $item['harga'] ?? 0;
                }
            }
            if ($request->has('dp')) {
                foreach ($request->dp as $item) {
                    $totalDp += $item['jumlah'] ?? 0;
                }
            }

            $grandTotal = ($totalPenawaran + $totalTambahan) - $diskon;
            $sisaPembayaran = $grandTotal - $totalDp;

            // 1. Update Invoice Data
            $invoice->update([
                'no_invoice' => $request->no_invoice,
                'nama_klien' => $request->nama_klien,
                'catatan_tambahan' => $request->catatan_tambahan,
                'total_penawaran' => $totalPenawaran,
                'total_tambahan' => $totalTambahan,
                'diskon' => $diskon,
                'grand_total' => $grandTotal,
                'total_dp' => $totalDp,
                'sisa_pembayaran' => $sisaPembayaran,
                'edited_at' => now(),
            ]);

            // 2. Update Merged Items
            $invoice->mergedItems()->delete();
            if ($request->has('merged_items')) {
                foreach ($request->merged_items as $mItem) {
                    $invoice->mergedItems()->create([
                        'ref_invoice_id' => $mItem['ref_invoice_id'] ?? null,
                        'invoice_no' => $mItem['invoice_no'],
                        'date' => $mItem['date'],
                        'due_date' => $mItem['due_date'],
                        'keterangan' => $mItem['keterangan'] ?? '-',
                        'currency' => $mItem['keterangan'] ?? '-',
                        'debit' => $mItem['debit'] ?? 0,
                    ]);
                }
            }

            // 3. Update Pekerjaan Tambahan
            $invoice->additions()->delete();
            if ($request->has('pekerjaan')) {
                foreach ($request->pekerjaan as $itemData) {
                    if (!empty($itemData['nama'])) {
                        $invoice->additions()->create([
                            'nama_pekerjaan' => $itemData['nama'],
                            'harga' => $itemData['harga'] ?? 0,
                        ]);
                    }
                }
            }

            // 4. Update Pembayaran DP
            $invoice->payments()->delete();
            if ($request->has('dp')) {
                foreach ($request->dp as $itemData) {
                    if (!empty($itemData['keterangan'])) {
                        $invoice->payments()->create([
                            'keterangan' => $itemData['keterangan'],
                            'jumlah' => $itemData['jumlah'] ?? 0,
                        ]);
                    }
                }
            }

            return redirect()->route('invoice.show', $invoice->id)->with('success', 'Invoice gabungan berhasil diperbarui!');
        }

        // Validasi dasar (tambahkan sesuai kebutuhan)
        $request->validate([
            'diskon' => 'nullable|numeric|min:0',
            'pekerjaan.*.nama' => 'nullable|string',
            'pekerjaan.*.harga' => 'nullable|numeric|min:0',
            'dp.*.keterangan' => 'nullable|string',
            'dp.*.jumlah' => 'nullable|numeric|min:0',
        ]);

        // --- Kalkulasi Ulang Total di Backend ---
        $total_penawaran = $invoice->total_penawaran; // Ambil dari data yg ada
        $total_tambahan = 0;
        $total_dp = 0;
        $diskon = $request->diskon ?? 0;

        if ($request->has('pekerjaan')) {
            foreach ($request->pekerjaan as $item) {
                $total_tambahan += $item['harga'] ?? 0;
            }
        }
        if ($request->has('dp')) {
            foreach ($request->dp as $item) {
                $total_dp += $item['jumlah'] ?? 0;
            }
        }

        $grand_total = ($total_penawaran + $total_tambahan) - $diskon;
        $sisa_pembayaran = $grand_total - $total_dp;
        // --- Akhir Kalkulasi ---

        // 1. Update data di tabel 'invoices'
        $invoice->update([
            'catatan_tambahan' => $request->catatan_tambahan,
            'total_tambahan' => $total_tambahan,
            'diskon' => $diskon,
            'grand_total' => $grand_total,
            'total_dp' => $total_dp,
            'sisa_pembayaran' => $sisa_pembayaran,
            'edited_at' => now(),
        ]);

        // 2. Hapus data lama dan simpan data baru ke 'invoice_additions'
        $invoice->additions()->delete();
        if ($request->has('pekerjaan')) {
            foreach ($request->pekerjaan as $itemData) {
                if (!empty($itemData['nama'])) {
                    $invoice->additions()->create([
                        'nama_pekerjaan' => $itemData['nama'],
                        'harga' => $itemData['harga'] ?? 0,
                    ]);
                }
            }
        }

        // 3. Hapus data lama dan simpan data baru ke 'invoice_payments'
        $invoice->payments()->delete();
        if ($request->has('dp')) {
            foreach ($request->dp as $itemData) {
                if (!empty($itemData['keterangan'])) {
                    $invoice->payments()->create([
                        'keterangan' => $itemData['keterangan'],
                        'jumlah' => $itemData['jumlah'] ?? 0,
                    ]);
                }
            }
        }

        // Alihkan ke halaman show invoice dengan pesan sukses
        return redirect()->route('invoice.show', $invoice->id)->with('success', 'Invoice berhasil diperbarui!');
    }

    /**
     * Menghapus data invoice dari database.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoice.histori')->with('success', 'Invoice berhasil dihapus!');
    }

    /**
     * Menampilkan form khusus untuk menggabungkan beberapa invoice.
     */
    public function combineForm(Request $request)
    {
        if (!$request->has('selected_invoices') || !is_array($request->input('selected_invoices'))) {
            return redirect()->route('invoice.histori')->with('error', 'Silakan centang minimal 2 invoice pada tabel terlebih dahulu.');
        }

        $request->validate([
            'selected_invoices' => 'required|array|min:2',
            'selected_invoices.*' => 'exists:invoices,id',
        ], [
            'selected_invoices.required' => 'Pilih minimal 2 invoice untuk digabungkan.',
            'selected_invoices.min' => 'Pilih minimal 2 invoice untuk digabungkan.',
        ]);

        $ids = $request->input('selected_invoices');
        $selectedInvoices = Invoice::with(['offer.items', 'offer.jasaItems', 'additions', 'payments'])
            ->whereIn('id', $ids)
            ->orderBy('created_at', 'asc')
            ->get();

        if ($selectedInvoices->count() < 2) {
            return redirect()->route('invoice.histori')->with('error', 'Minimal 2 invoice valid harus dipilih.');
        }

        // Akumulasi data awal
        $totalPenawaran = $selectedInvoices->sum('total_penawaran');
        
        // Ambil nama klien (cukup salah satu nama klien dari invoice terpilih)
        $clientNames = $selectedInvoices->pluck('nama_klien')->filter()->first() ?? '';

        // Kumpulkan semua pekerjaan tambahan dari invoice terpilih
        $combinedAdditions = [];
        foreach ($selectedInvoices as $inv) {
            foreach ($inv->additions as $add) {
                $combinedAdditions[] = [
                    'nama' => $add->nama_pekerjaan . " (dari " . $inv->no_invoice . ")",
                    'harga' => $add->harga
                ];
            }
        }

        // Kumpulkan semua DP dari invoice terpilih
        $combinedPayments = [];
        foreach ($selectedInvoices as $inv) {
            foreach ($inv->payments as $pay) {
                $combinedPayments[] = [
                    'keterangan' => $pay->keterangan . " (dari " . $inv->no_invoice . ")",
                    'jumlah' => $pay->jumlah
                ];
            }
        }

        // Total diskon awal (akumulasi diskon dari invoice terpilih)
        $totalDiskon = $selectedInvoices->sum('diskon');

        // Buat No. Invoice Gabungan Default: 00[IDs]/INV-GABUNG/TGI/[ROMAWI]/[TAHUN]
        $bulanRomawi = [1=>'I', 2=>'II', 3=>'III', 4=>'IV', 5=>'V', 6=>'VI', 7=>'VII', 8=>'VIII', 9=>'IX', 10=>'X', 11=>'XI', 12=>'XII'];
        $currentMonth = date('n');
        $currentYear = date('Y');
        $romawi = $bulanRomawi[$currentMonth];
        $idChain = implode('-', $ids);
        $defaultNoInvoice = "00{$idChain}/INV-GABUNG/TGI/{$romawi}/{$currentYear}";

        return view('invoice.combine_form', [
            'selectedInvoices' => $selectedInvoices,
            'clientNames' => $clientNames,
            'defaultNoInvoice' => $defaultNoInvoice,
            'totalPenawaran' => $totalPenawaran,
            'combinedAdditions' => $combinedAdditions,
            'combinedPayments' => $combinedPayments,
            'totalDiskon' => $totalDiskon,
        ]);
    }

    /**
     * Menyimpan invoice gabungan baru ke database.
     */
    public function storeCombined(Request $request)
    {
        $request->validate([
            'selected_invoice_ids' => 'required|array|min:2',
            'nama_klien' => 'required|string|max:255',
            'no_invoice' => 'required|string|max:255',
            'diskon' => 'nullable|numeric|min:0',
            'pekerjaan.*.nama' => 'nullable|string',
            'pekerjaan.*.harga' => 'nullable|numeric|min:0',
            'dp.*.keterangan' => 'nullable|string',
            'dp.*.jumlah' => 'nullable|numeric|min:0',
            'merged_items.*.date' => 'required|date',
            'merged_items.*.due_date' => 'required|date',
            'merged_items.*.invoice_no' => 'required|string',
            'merged_items.*.debit' => 'required|numeric',
        ]);

        $ids = $request->input('selected_invoice_ids');
        $selectedInvoices = Invoice::whereIn('id', $ids)->get();

        if ($selectedInvoices->isEmpty()) {
            return redirect()->route('invoice.histori')->with('error', 'Invoice terpilih tidak ditemukan.');
        }

        // Ambil offer_id dari invoice pertama sebagai penanda referensi offer
        $firstInvoice = $selectedInvoices->first();
        $offerId = $firstInvoice->offer_id;

        // Total penawaran adalah total akumulasi dari penawaran invoice-invoice terpilih
        $totalPenawaran = $selectedInvoices->sum('total_penawaran');
        
        $totalTambahan = 0;
        $totalDp = 0;
        $diskon = $request->diskon ?? 0;

        if ($request->has('pekerjaan')) {
            foreach ($request->pekerjaan as $item) {
                $totalTambahan += $item['harga'] ?? 0;
            }
        }
        if ($request->has('dp')) {
            foreach ($request->dp as $item) {
                $totalDp += $item['jumlah'] ?? 0;
            }
        }

        $grandTotal = ($totalPenawaran + $totalTambahan) - $diskon;
        $sisaPembayaran = $grandTotal - $totalDp;

        // 1. Simpan Invoice Gabungan dengan status "merge"
        $invoice = Invoice::create([
            'offer_id' => $offerId,
            'status' => 'merge',
            'no_invoice' => $request->no_invoice,
            'nama_klien' => $request->nama_klien,
            'catatan_tambahan' => $request->catatan_tambahan,
            'total_penawaran' => $totalPenawaran,
            'total_tambahan' => $totalTambahan,
            'diskon' => $diskon,
            'grand_total' => $grandTotal,
            'total_dp' => $totalDp,
            'sisa_pembayaran' => $sisaPembayaran,
        ]);

        // 2. Simpan Rincian Items Invoice Gabungan (Piutang Statement Items)
        if ($request->has('merged_items')) {
            foreach ($request->merged_items as $itemData) {
                $invoice->mergedItems()->create([
                    'ref_invoice_id' => $itemData['ref_invoice_id'] ?? null,
                    'invoice_no' => $itemData['invoice_no'],
                    'date' => $itemData['date'],
                    'due_date' => $itemData['due_date'],
                    'keterangan' => $itemData['keterangan'] ?? '-',
                    'currency' => $itemData['keterangan'] ?? '-',
                    'debit' => $itemData['debit'] ?? 0,
                ]);
            }
        }

        // 3. Simpan Pekerjaan Tambahan
        if ($request->has('pekerjaan')) {
            foreach ($request->pekerjaan as $itemData) {
                if (!empty($itemData['nama'])) {
                    $invoice->additions()->create([
                        'nama_pekerjaan' => $itemData['nama'],
                        'harga' => $itemData['harga'] ?? 0,
                    ]);
                }
            }
        }

        // 4. Simpan Pembayaran DP
        if ($request->has('dp')) {
            foreach ($request->dp as $itemData) {
                if (!empty($itemData['keterangan'])) {
                    $invoice->payments()->create([
                        'keterangan' => $itemData['keterangan'],
                        'jumlah'     => $itemData['jumlah'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('invoice.histori')->with('success', 'Invoice gabungan (Piutang Statement) berhasil disimpan!');
    }

    /**
     * Admin menandai satu atau beberapa invoice sebagai "Persiapkan".
     * Hanya invoice yang belum pernah dikonfirmasi Staff Gudang yang dapat dipersiapkan.
     */
    public function persiapkan(Request $request)
    {
        $request->validate([
            'selected_invoices'   => 'required|array|min:1',
            'selected_invoices.*' => 'integer|exists:invoices,id',
        ]);

        $ids = $request->input('selected_invoices');

        // Invoice yang sudah dikonfirmasi oleh Staff Gudang tidak boleh dipersiapkan ulang
        $invoices = Invoice::whereIn('id', $ids)
            ->whereNull('persiapan_confirmed_at')
            ->get();

        if ($invoices->isEmpty()) {
            return redirect()->route('invoice.histori')
                ->with('error', 'Semua invoice yang dipilih sudah pernah dikonfirmasi oleh Staff Gudang dan tidak dapat dipersiapkan ulang.');
        }

        // =========================================================================
        // 1. VALIDASI PRODUK TERDAFTAR:
        // Hanya invoice produk yang SEMUA itemnya terdaftar di Master Harga Produk
        // yang boleh dipersiapkan untuk Staff Gudang & Driver.
        // =========================================================================
        $produkTidakTerdaftarErrors = [];
        $tidakAdaProdukErrors = [];
        $bukanProdukErrors = [];

        foreach ($invoices as $inv) {
            // Hanya invoice berjenis 'produk' yang relevan untuk persiapan fisik produk
            if ($inv->jenis !== 'produk') {
                $bukanProdukErrors[] = "Invoice {$inv->no_invoice}: Hanya invoice berjenis 'Produk' yang dapat dipersiapkan untuk gudang.";
                continue;
            }

            if (!$inv->offer || !$inv->offer->items || $inv->offer->items->isEmpty()) {
                $tidakAdaProdukErrors[] = "Invoice {$inv->no_invoice}: Tidak memiliki item produk.";
                continue;
            }

            $hasValidProduct = false;
            foreach ($inv->offer->items as $item) {
                if (empty($item->nama_produk)) {
                    continue;
                }
                $qty = (int) round((float) ($item->volume ?? 0));
                if ($qty <= 0) {
                    continue;
                }

                $hasValidProduct = true;
                $namaProduk = trim($item->nama_produk);
                $product = $this->findProductVariant($namaProduk, $item->area_dinding);

                // JIKA PRODUK TIDAK TERDAFTAR DI MASTER HARGA PRODUK: TOLAK!
                if (!$product) {
                    $produkTidakTerdaftarErrors[] = "Invoice {$inv->no_invoice}: Produk '{$namaProduk}'" . (!empty($item->area_dinding) && $item->area_dinding !== '-' ? " (Ukuran: {$item->area_dinding})" : '') . " tidak terdaftar di Data Master Harga Produk.";
                }
            }

            if (!$hasValidProduct) {
                $tidakAdaProdukErrors[] = "Invoice {$inv->no_invoice}: Tidak memiliki item produk dengan kuantitas yang valid untuk dipersiapkan.";
            }
        }

        if (!empty($bukanProdukErrors)) {
            $pesan = "Invoice tidak dapat dipersiapkan:\n• " . implode("\n• ", array_unique($bukanProdukErrors));
            return redirect()->route('invoice.histori')->with('error', $pesan);
        }

        if (!empty($produkTidakTerdaftarErrors)) {
            $pesan = "Invoice TIDAK DAPAT dipersiapkan karena terdapat produk yang tidak terdaftar di Data Master Harga Produk:\n• " 
                . implode("\n• ", array_unique($produkTidakTerdaftarErrors)) 
                . "\n\nSistem hanya mengizinkan persiapan untuk produk yang terdaftar di Data Master Harga Produk agar stok dapat dikelola oleh Staf Gudang dan Driver. Silakan daftarkan produk tersebut terlebih dahulu di menu Daftar Harga Produk.";
            return redirect()->route('invoice.histori')->with('error', $pesan);
        }

        if (!empty($tidakAdaProdukErrors)) {
            $pesan = "Invoice tidak dapat dipersiapkan:\n• " . implode("\n• ", array_unique($tidakAdaProdukErrors));
            return redirect()->route('invoice.histori')->with('error', $pesan);
        }

        // =========================================================================
        // 2. VALIDASI STOK: Jika stok < total qty produk di invoice, invoice tidak bisa dipersiapkan
        // =========================================================================
        $stokKurangErrors = [];

        // 1. Cek ketersediaan stok per masing-masing invoice
        foreach ($invoices as $inv) {
            if (!$inv->offer || !$inv->offer->items) {
                continue;
            }

            // Kumpulkan total qty per produk untuk invoice ini
            $kebutuhanInvoice = [];
            foreach ($inv->offer->items as $item) {
                if (empty($item->nama_produk)) {
                    continue;
                }
                $qty = (int) round((float) ($item->volume ?? 0));
                if ($qty <= 0) {
                    continue;
                }

                $product = $this->findProductVariant($item->nama_produk, $item->area_dinding);
                if ($product) {
                    $pid = $product->id;
                    if (!isset($kebutuhanInvoice[$pid])) {
                        $label = $product->nama_produk . (!empty($product->ukuran) ? " ({$product->ukuran})" : '');
                        $kebutuhanInvoice[$pid] = [
                            'product' => $product,
                            'label'   => $label,
                            'qty'     => 0,
                        ];
                    }
                    $kebutuhanInvoice[$pid]['qty'] += $qty;
                }
            }

            // Cek setiap varian produk terdaftar terhadap stok di database
            foreach ($kebutuhanInvoice as $info) {
                if ($info['product']->stok < $info['qty']) {
                    $stokKurangErrors[] = "Invoice {$inv->no_invoice}: Produk '{$info['label']}' (Stok tersedia: {$info['product']->stok}, Dibutuhkan: {$info['qty']})";
                }
            }
        }

        // 2. Jika ada beberapa invoice dipilih sekaligus, cek juga akumulasi total gabungan
        if (empty($stokKurangErrors) && $invoices->count() > 1) {
            $totalKebutuhanGabungan = [];
            foreach ($invoices as $inv) {
                if (!$inv->offer || !$inv->offer->items) {
                    continue;
                }
                foreach ($inv->offer->items as $item) {
                    if (empty($item->nama_produk)) {
                        continue;
                    }
                    $qty = (int) round((float) ($item->volume ?? 0));
                    if ($qty <= 0) {
                        continue;
                    }

                    $product = $this->findProductVariant($item->nama_produk, $item->area_dinding);
                    if ($product) {
                        $pid = $product->id;
                        if (!isset($totalKebutuhanGabungan[$pid])) {
                            $label = $product->nama_produk . (!empty($product->ukuran) ? " ({$product->ukuran})" : '');
                            $totalKebutuhanGabungan[$pid] = [
                                'product' => $product,
                                'label'   => $label,
                                'qty'     => 0,
                            ];
                        }
                        $totalKebutuhanGabungan[$pid]['qty'] += $qty;
                    }
                }
            }

            foreach ($totalKebutuhanGabungan as $info) {
                if ($info['product']->stok < $info['qty']) {
                    $stokKurangErrors[] = "Total kebutuhan produk '{$info['label']}' dari seluruh invoice yang dipilih adalah {$info['qty']}, sedangkan total stok tersedia hanya {$info['product']->stok}.";
                }
            }
        }

        // Jika ditemukan stok tidak mencukupi, gagalkan proses persiapan
        if (!empty($stokKurangErrors)) {
            $pesan = "Invoice tidak dapat dipersiapkan karena total stok kurang dari total qty produk yang dibutuhkan:\n• " . implode("\n• ", $stokKurangErrors);
            return redirect()->route('invoice.histori')->with('error', $pesan);
        }

        $validIds = $invoices->pluck('id')->toArray();

        Invoice::whereIn('id', $validIds)->update([
            'is_persiapan'           => true,
            'persiapan_at'           => now(),
            'persiapan_confirmed_at' => null,
        ]);

        $count = count($validIds);
        $pesan = "{$count} invoice berhasil ditandai sebagai \"Persiapkan\". Driver dan Staff Gudang akan menerima notifikasi.";
        if (count($ids) > $count) {
            $pesan .= " Beberapa invoice dilewati karena sudah dikonfirmasi oleh Staff Gudang.";
        }

        return redirect()->route('invoice.histori')->with('success', $pesan);
    }

    /**
     * Super User / Admin membatalkan status "Persiapkan" pada satu invoice.
     * Invoice yang sudah dikonfirmasi oleh Staff Gudang TIDAK BISA dibatalkan lagi.
     */
    public function batalPersiapkan(Invoice $invoice)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->route('invoice.histori')
                ->with('error', 'Hanya Super Admin yang dapat membatalkan status persiapan.');
        }

        // Invoice yang sudah dikonfirmasi oleh staf gudang tidak bisa dibatalkan lagi
        if ($invoice->persiapan_confirmed_at !== null) {
            return redirect()->route('invoice.histori')
                ->with('error', "Invoice {$invoice->no_invoice} sudah dikonfirmasi oleh Staff Gudang dan tidak dapat dibatalkan lagi.");
        }

        if (!$invoice->is_persiapan) {
            return redirect()->route('invoice.histori')
                ->with('error', "Invoice {$invoice->no_invoice} tidak sedang dalam status persiapan.");
        }

        $invoice->update([
            'is_persiapan'           => false,
            'persiapan_at'           => null,
            'persiapan_confirmed_at' => null,
        ]);

        return redirect()->route('invoice.histori')
            ->with('success', "Status persiapan untuk invoice {$invoice->no_invoice} berhasil dibatalkan.");
    }

    /**
     * Super User / Admin membatalkan status "Persiapkan" pada beberapa invoice sekaligus (bulk).
     * Invoice yang sudah dikonfirmasi oleh Staff Gudang TIDAK BISA dibatalkan lagi.
     */
    public function batalPersiapkanBulk(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->route('invoice.histori')
                ->with('error', 'Hanya Super Admin yang dapat membatalkan status persiapan.');
        }

        $request->validate([
            'selected_invoices'   => 'required|array|min:1',
            'selected_invoices.*' => 'integer|exists:invoices,id',
        ]);

        $ids = $request->input('selected_invoices');

        // Filter hanya invoice yang sedang dalam status persiapan dan BELUM dikonfirmasi staf gudang
        $invoices = Invoice::whereIn('id', $ids)
            ->where('is_persiapan', true)
            ->whereNull('persiapan_confirmed_at')
            ->get();

        if ($invoices->isEmpty()) {
            return redirect()->route('invoice.histori')
                ->with('error', 'Tidak ada invoice yang dapat dibatalkan. Invoice yang sudah dikonfirmasi oleh Staff Gudang tidak dapat dibatalkan lagi.');
        }

        $validIds = $invoices->pluck('id')->toArray();
        $count = count($validIds);

        Invoice::whereIn('id', $validIds)->update([
            'is_persiapan'           => false,
            'persiapan_at'           => null,
            'persiapan_confirmed_at' => null,
        ]);

        $pesan = "Status persiapan untuk {$count} invoice berhasil dibatalkan.";
        if (count($ids) > $count) {
            $pesan .= " Beberapa invoice dilewati karena sudah dikonfirmasi oleh Staff Gudang.";
        }

        return redirect()->route('invoice.histori')->with('success', $pesan);
    }

    /**
     * Cari produk di tabel products berdasarkan nama_produk dan ukuran kemasan (jika ada).
     */
    private function findProductVariant($namaProduk, $ukuran = null)
    {
        $namaProduk = trim($namaProduk);
        $ukuran = !empty($ukuran) && $ukuran !== '-' ? trim($ukuran) : null;

        if ($ukuran) {
            $product = Product::where('nama_produk', $namaProduk)
                ->where('ukuran', $ukuran)
                ->first();
            if (!$product) {
                $product = Product::whereRaw('LOWER(TRIM(nama_produk)) = ?', [strtolower($namaProduk)])
                    ->whereRaw('LOWER(TRIM(ukuran)) = ?', [strtolower($ukuran)])
                    ->first();
            }
            if (!$product) {
                $cleanUkuran = preg_replace('/\s+/', '', strtolower($ukuran));
                $product = Product::whereRaw('LOWER(TRIM(nama_produk)) = ?', [strtolower($namaProduk)])
                    ->whereRaw("REPLACE(LOWER(TRIM(COALESCE(ukuran, ''))), ' ', '') = ?", [$cleanUkuran])
                    ->first();
            }
            if ($product) {
                return $product;
            }
        }

        // Fallback: cari berdasarkan nama_produk saja
        $product = Product::where('nama_produk', $namaProduk)->first();
        if (!$product) {
            $product = Product::whereRaw('LOWER(TRIM(nama_produk)) = ?', [strtolower($namaProduk)])->first();
        }
        return $product;
    }

    /**
     * Kurangi stok produk terdaftar di database secara otomatis berdasarkan item invoice.
     */
    private function kurangiStokProdukDariInvoice(Invoice $invoice)
    {
        // Pastikan relasi offer.items termuat
        if (!$invoice->relationLoaded('offer')) {
            $invoice->load(['offer.items']);
        } elseif ($invoice->offer && !$invoice->offer->relationLoaded('items')) {
            $invoice->offer->load('items');
        }

        if ($invoice->offer && $invoice->offer->items) {
            foreach ($invoice->offer->items as $item) {
                if (empty($item->nama_produk)) {
                    continue;
                }

                $qty = (int) round((float) ($item->volume ?? 0));
                if ($qty <= 0) {
                    continue;
                }

                $product = $this->findProductVariant($item->nama_produk, $item->area_dinding);

                // Jika produk terdaftar di tabel products, kurangi stoknya
                if ($product) {
                    $product->decrement('stok', $qty);
                }
            }
        }
    }

    /**
     * Staff Gudang mengkonfirmasi bahwa invoice yang dipersiapkan sudah selesai dipersiapkan.
     * Secara otomatis memotong stok produk jika produk tersebut terdaftar.
     */
    public function konfirmasiPersiapan(Invoice $invoice)
    {
        // Hanya Staff Gudang yang dapat mengkonfirmasi
        if (!auth()->check() || auth()->user()->role !== 'staff_gudang') {
            return redirect()->route('invoice.histori')
                ->with('error', 'Hanya Staff Gudang yang dapat mengkonfirmasi persiapan.');
        }

        if ($invoice->persiapan_confirmed_at !== null) {
            return redirect()->route('invoice.histori')
                ->with('error', 'Invoice ini sudah pernah dikonfirmasi sebelumnya.');
        }

        if (!$invoice->is_persiapan) {
            return redirect()->route('invoice.histori')
                ->with('error', 'Invoice ini tidak dalam status Persiapan.');
        }

        DB::transaction(function () use ($invoice) {
            $this->kurangiStokProdukDariInvoice($invoice);

            $invoice->update([
                'is_persiapan'           => false,
                'persiapan_confirmed_at' => now(),
            ]);
        });

        return redirect()->route('invoice.histori')
            ->with('success', "Invoice {$invoice->no_invoice} telah dikonfirmasi dan stok produk berhasil dipotong. Status persiapan selesai.");
    }

    /**
     * Staff Gudang mengkonfirmasi semua notifikasi persiapan sekaligus.
     * Secara otomatis memotong stok produk yang terdaftar untuk semua invoice terkait.
     */
    public function konfirmasiSemuaPersiapan(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'staff_gudang') {
            return redirect()->route('invoice.histori')
                ->with('error', 'Hanya Staff Gudang yang dapat mengkonfirmasi persiapan.');
        }

        $invoices = Invoice::where('is_persiapan', true)
            ->whereNull('persiapan_confirmed_at')
            ->with(['offer.items'])
            ->get();

        $count = $invoices->count();

        if ($count === 0) {
            return redirect()->route('invoice.histori')
                ->with('error', 'Tidak ada invoice dalam status persiapan yang perlu dikonfirmasi.');
        }

        DB::transaction(function () use ($invoices) {
            foreach ($invoices as $inv) {
                $this->kurangiStokProdukDariInvoice($inv);

                $inv->update([
                    'is_persiapan'           => false,
                    'persiapan_confirmed_at' => now(),
                ]);
            }
        });

        return redirect()->route('invoice.histori')
            ->with('success', "Semua notifikasi persiapan ({$count} invoice) telah berhasil dikonfirmasi dan stok produk berhasil dipotong.");
    }
}

