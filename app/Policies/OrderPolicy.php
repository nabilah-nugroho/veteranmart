<?php

// app/Policies/OrderPolicy.php
namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->buyer_id || $user->id === $order->seller_id;
    }

    public function updateStatus(User $user, Order $order, string $newStatus): bool
    {
        // Seller dapat konfirmasi, proses, selesaikan, atau tolak pesanan
        if ($user->id === $order->seller_id) {
            return in_array($newStatus, ['confirmed', 'processing', 'completed', 'rejected']);
        }

        // Buyer hanya dapat membatalkan pesanan yang masih pending atau menandai selesai
        if ($user->id === $order->buyer_id) {
            if ($newStatus === 'cancelled') {
                return $order->status === 'pending';
            }
            if ($newStatus === 'completed') {
                return in_array($order->status, ['confirmed', 'processing']);
            }
        }

        return false;
    }
}