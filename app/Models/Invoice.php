<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $guarded = []; // Izinkan semua kolom diisi

    protected $casts = [
        'edited_at' => 'datetime',
    ];

    // Accessor jenis invoice: 'produk' atau 'proyek'
    public function getJenisAttribute()
    {
        if ($this->offer && $this->offer->jenis_penawaran === 'produk') {
            return 'produk';
        }
        return 'proyek';
    }

    // Relasi ke Penawaran (Offer) aslinya
    public function offer() {
        return $this->belongsTo(Offer::class);
    }

    // Relasi ke Pekerjaan Tambahan
    public function additions() {
        return $this->hasMany(InvoiceAddition::class);
    }

    // Relasi ke Pembayaran DP
    public function payments() {
        return $this->hasMany(InvoicePayment::class);
    }

    // Relasi ke Item Invoice Merged (Piutang Statement)
    public function mergedItems() {
        return $this->hasMany(InvoiceMergedItem::class, 'merged_invoice_id')->orderBy('date', 'asc');
    }
}