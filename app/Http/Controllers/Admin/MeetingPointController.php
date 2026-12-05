<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MeetingPoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeetingPointController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = MeetingPoint::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);
        return response()->json($query->latest()->paginate($perPage));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:meeting_points,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $meetingPoint = MeetingPoint::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Titik temu berhasil ditambahkan.',
            'data' => $meetingPoint,
        ], 201);
    }

    public function update(Request $request, MeetingPoint $meetingPoint): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:meeting_points,name,' . $meetingPoint->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $meetingPoint->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? $meetingPoint->is_active,
        ]);

        return response()->json([
            'message' => 'Titik temu berhasil diperbarui.',
            'data' => $meetingPoint,
        ]);
    }

    public function destroy(MeetingPoint $meetingPoint): JsonResponse
    {
        $meetingPoint->delete();

        return response()->json([
            'message' => 'Titik temu berhasil dihapus.',
        ]);
    }
}