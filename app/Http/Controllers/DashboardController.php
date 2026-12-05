<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->input('bulan', now()->format('Y-m'));

        if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = now()->format('Y-m');
        }

        try {
            $date = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        } catch (\Exception $e) {
            $selectedMonth = now()->format('Y-m');
            $date = now()->startOfMonth();
        }

        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();
        $daysInMonth = $date->daysInMonth;

        $offersInMonth = Offer::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->get(['id', 'jenis_penawaran', 'total_keseluruhan', 'created_at']);

        $labels = [];
        $jasaCounts = array_fill(1, $daysInMonth, 0);
        $produkCounts = array_fill(1, $daysInMonth, 0);
        $jasaNominals = array_fill(1, $daysInMonth, 0);
        $produkNominals = array_fill(1, $daysInMonth, 0);

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $labels[] = (string) $day;
        }

        foreach ($offersInMonth as $offer) {
            $day = $offer->created_at->day;
            $nominal = (float) ($offer->total_keseluruhan ?? 0);

            if ($offer->jenis_penawaran === 'produk') {
                $produkCounts[$day]++;
                $produkNominals[$day] += $nominal;
            } else {
                $jasaCounts[$day]++;
                $jasaNominals[$day] += $nominal;
            }
        }

        return view('dashboard', [
            'selectedMonth' => $selectedMonth,
            'selectedMonthLabel' => $date->copy()->translatedFormat('F Y'),
            'chartLabels' => $labels,
            'chartJasaCounts' => array_values($jasaCounts),
            'chartProdukCounts' => array_values($produkCounts),
            'chartJasaNominals' => array_values($jasaNominals),
            'chartProdukNominals' => array_values($produkNominals),
            'totalJasaBulan' => array_sum($jasaCounts),
            'totalProdukBulan' => array_sum($produkCounts),
            'nominalJasaBulan' => array_sum($jasaNominals),
            'nominalProdukBulan' => array_sum($produkNominals),
        ]);
    }
}
