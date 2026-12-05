<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdminUserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = User::query()->withCount('products');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);

        return AdminUserResource::collection(
            $query->latest()->paginate($perPage)
        );
    }

    public function updateStatus(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['pending', 'active', 'inactive', 'suspended'])],
        ]);

        if ($request->user()?->id === $user->id && $validated['status'] !== 'active') {
            return response()->json([
                'message' => 'Tidak dapat menonaktifkan akun admin yang sedang digunakan.',
            ], 422);
        }

        $user->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status user berhasil diperbarui.',
            'data' => new AdminUserResource($user->loadCount('products')),
        ]);
    }
}