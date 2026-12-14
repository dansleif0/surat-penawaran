<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_klien',
        'client_details',
        'perihal',
        'produk_nama',
        'area_dinding',
        'volume',
        'harga_per_m2',
        'jasa_nama',
        'jasa_harga',
        'volume',       // TAMBAHAN BARU
        'satuan',       // TAMBAHAN BARU
        'harga_satuan', // TAMBAHAN BARU
        'harga_jasa',   // Ini untuk TOTAL HARGA (Volume x Harga Satuan)
        'diskon_global',
        'pisah_kriteria_total',
        'hilangkan_grand_total',
        'opsi_paket',
        'tampilkan_detail',
        'jenis_penawaran',
        'total_keseluruhan',
        'edited_at',
    ];

    protected $casts = [
        'edited_at' => 'datetime',
    ];

    public function getSatuanAttribute($value)
    {
        return OfferJasa::formatSatuanValue($value);
    }

    public function setSatuanAttribute($value)
    {
        $this->attributes['satuan'] = OfferJasa::formatSatuanValue($value);
    }

    public function items()
    {
        return $this->hasMany(OfferItem::class);
    }

    public function jasaItems()
    {
        return $this->hasMany(OfferJasa::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function bast()
    {
        return $this->hasOne(Bast::class);
    }

    public function basts()
    {
        return $this->hasMany(Bast::class);
    }

    public function getStatusAttribute(): string
    {
        $hasInvoice = isset($this->invoices_exists)
            ? (bool)$this->invoices_exists
            : ($this->relationLoaded('invoices') ? $this->invoices->isNotEmpty() : $this->invoices()->exists());

        if ($hasInvoice) {
            return 'Finished';
        }

        if ($this->created_at && $this->created_at->copy()->addMonth()->isPast()) {
            return 'Expired';
        }

        return 'In Progress';
    }

    public function getStatusPenawaranAttribute(): string
    {
        return $this->status;
    }
}