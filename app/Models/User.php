<?php

namespace App\Models;

// ... use statements yang sudah ada ...

class User extends Authenticatable
{
    // ... trait dan konfigurasi lain ...

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}