<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    protected $table = 'produk';

    protected $primaryKey = 'nama_produk';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nama_produk',
        'kategori_nama',
        'harga',
        'deskripsi',
        'foto',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_nama', 'nama_kategori');
    }
}
