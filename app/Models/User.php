<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // <-- Tambahkan baris ini
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
    // ... sisa kode user lainnya ...
}