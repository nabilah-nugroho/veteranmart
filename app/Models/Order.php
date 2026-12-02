<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'code', 'buyer_id', 'seller_id', 'meeting_point_id',
        'status', 'total_price', 'note', 'meet_at',
    ];

    protected $casts = [
        'meet_at' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->code)) {
                do {
                    $code = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
                } while (self::where('code', $code)->exists());

                $order->code = $code;
            }
        });
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function meetingPoint()
    {
        return $this->belongsTo(MeetingPoint::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}