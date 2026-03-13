<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'tipe_transaksi',
        'jumlah',
        'keterangan',
        'tanggal_transaksi'
    ];

    // Relasi balik: Satu catatan stok ini milik satu Item (Bahan Baku)
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
