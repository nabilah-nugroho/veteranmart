<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if (! $this->isAdmin($request->user())) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya admin yang dapat melihat seluruh laporan.',
            ], 403);
        }

        $reports = Report::with(['reporter', 'product', 'reportedUser', 'handler'])
            ->latest()
            ->get();

        return response()->json([
            'data' => $reports,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'exists:products,id', 'required_without:reported_user_id'],
            'reported_user_id' => ['nullable', 'exists:users,id', 'required_without:product_id'],
            'reason' => ['required', 'string', 'max:255'],
            'detail' => ['nullable', 'string', 'max:2000'],
        ]);

        $report = Report::create([
            'reporter_id' => $request->user()->id,
            'product_id' => $validated['product_id'] ?? null,
            'reported_user_id' => $validated['reported_user_id'] ?? null,
            'reason' => $validated['reason'],
            'detail' => $validated['detail'] ?? null,
            'status' => 'pending',
            'handled_by' => null,
        ]);

        return response()->json([
            'message' => 'Laporan berhasil dikirim.',
            'data' => $report->load(['reporter', 'product', 'reportedUser']),
        ], 201);
    }

    public function show(Request $request, Report $report): JsonResponse
    {
        if (! $this->isAdmin($request->user())) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya admin yang dapat melihat detail laporan.',
            ], 403);
        }

        return response()->json([
            'data' => $report->load(['reporter', 'product', 'reportedUser', 'handler']),
        ]);
    }

    public function updateStatus(Request $request, Report $report): JsonResponse
    {
        $admin = $request->user();

        if (! $this->isAdmin($admin)) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya admin yang dapat mengubah status laporan.',
            ], 403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(Report::STATUSES)],
        ]);

        $report->update([
            'status' => $validated['status'],
            'handled_by' => $admin->id,
        ]);

        return response()->json([
            'message' => 'Status laporan diperbarui.',
            'data' => $report->fresh(['reporter', 'product', 'reportedUser', 'handler']),
        ]);
    }

    private function isAdmin($user): bool
    {
        return ($user->role ?? null) === 'admin' || (bool) ($user->is_admin ?? false);
    }
}