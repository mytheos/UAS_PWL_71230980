<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peralatan extends Model
{
    use HasFactory;

    protected $table = 'peralatan';

    public $timestamps = false;

    protected $fillable = ['kode_alat', 'nama_alat', 'kategori', 'stok', 'kondisi'];

    public function transaksiPeminjaman(): HasMany
    {
        return $this->hasMany(TransaksiPeminjaman::class, 'peralatan_id');
    }
}
