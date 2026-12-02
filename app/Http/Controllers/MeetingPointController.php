<?php

namespace App\Http\Controllers;

use App\Models\MeetingPoint;
use Illuminate\Http\Request;

class MeetingPointController extends Controller
{
    // Menampilkan daftar meeting point (bisa diakses publik/user)
    public function index()
    {
        $meetingPoints = MeetingPoint::where('is_active', true)->get();
        return response()->json(['success' => true, 'data' => $meetingPoints]);
    }

    // Menambah meeting point (Khusus Admin)
    public function store(Request $request)
    {
        // Pastikan yang akses adalah admin
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $meetingPoint = MeetingPoint::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Meeting point berhasil ditambahkan',
            'data' => $meetingPoint
        ], 201);
    }

    // Mengupdate meeting point (Khusus Admin)
    public function update(Request $request, MeetingPoint $meetingPoint)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $meetingPoint->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Meeting point berhasil diperbarui',
            'data' => $meetingPoint
        ]);
    }

    // Menghapus meeting point (Khusus Admin)
    public function destroy(Request $request, MeetingPoint $meetingPoint)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        $meetingPoint->delete();

        return response()->json([
            'success' => true,
            'message' => 'Meeting point berhasil dihapus'
        ]);
    }
}