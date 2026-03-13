<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bahan',
        'kategori',
        'stok_saat_ini',
        'stok_minimum',
        'satuan',
        'supplier_id' 
    ];

    // Opsional tapi sangat disarankan: Buat fungsi relasi ke model Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
