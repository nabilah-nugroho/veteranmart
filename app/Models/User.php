<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==========================================
    // TAMBAHKAN RELASI DI DALAM CLASS INI
    // ==========================================
    
    public function buyerOrders() {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function sellerOrders() {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function reviewsGiven() {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function reviewsReceived() {
        return $this->hasMany(Review::class, 'reviewee_id');
    }
}