<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MeetingPoint;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [
                'users' => [
                    'total' => User::count(),
                    'active' => User::where('status', 'active')->count(),
                    'pending' => User::where('status', 'pending')->count(),
                    'suspended' => User::where('status', 'suspended')->count(),
                    ],
                'products' => [
                    'total' => Product::count(),
                    'aktif' => Product::where('status', 'aktif')->count(),
                    'terjual' => Product::where('status', 'terjual')->count(),
                    'disembunyikan' => Product::where('status', 'disembunyikan')->count(),
                    ],
                
                'categories' => [
                    'total' => Category::count(),
                ],
                'meeting_points' => [
                    'total' => MeetingPoint::count(),
                    'active' => MeetingPoint::where('is_active', true)->count(),
                ],
                'orders' => [
                    'total' => Order::count(),
                ]
            ],
        ]);
    }
}