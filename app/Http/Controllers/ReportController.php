<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
  private function ensureAdmin(Request $request): void
    {
        // Memastikan user yang login memiliki flag is_admin true
        if (!$request->user() || !$request->user()->is_admin) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengakses fitur ini.');
        }
    }

    // Admin: Daftar seluruh laporan
    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $reports = Report::with(['reporter', 'reportedUser', 'product', 'handler'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10);

        return response()->json($reports);
    }

    // Admin: Detail laporan
    public function show(Request $request, Report $report)
    {
        $this->ensureAdmin($request);

        return response()->json(
            $report->load(['reporter', 'reportedUser', 'product', 'handler'])
        );
    }

    // User: Buat laporan produk atau user
    public function store(Request $request)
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
        ]);

        return response()->json([
            'message' => 'Laporan berhasil dikirim.',
            'data' => $report,
        ], 201);
    }

    // Admin: Ubah status laporan
    public function updateStatus(Request $request, Report $report)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewed,resolved,rejected'],
        ]);

        $report->update([
            'status' => $validated['status'],
            'handled_by' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Status laporan diperbarui.',
            'data' => $report->fresh('handler'),
        ]);
    }
}
