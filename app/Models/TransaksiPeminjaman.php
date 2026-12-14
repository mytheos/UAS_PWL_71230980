<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'transaksi_peminjaman';

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'peralatan_id', 'jumlah', 'tanggal_pinjam', 'tanggal_kembali', 'status',
    ];

    protected function casts(): array
    {
        return ['tanggal_pinjam' => 'date:Y-m-d', 'tanggal_kembali' => 'date:Y-m-d'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function peralatan(): BelongsTo
    {
        return $this->belongsTo(Peralatan::class, 'peralatan_id');
    }
}
