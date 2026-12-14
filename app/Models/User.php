<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];

    protected $rememberTokenName = null;

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function transaksiPeminjaman(): HasMany
    {
        return $this->hasMany(TransaksiPeminjaman::class, 'user_id');
    }
}
