<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Report::query()->with([
            'reporter:id,name,email',
            'product:id,title,status',
            'reportedUser:id,name,email,status',
            'handler:id,name',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhere('detail', 'like', "%{$search}%")
                    ->orWhereHas('reporter', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);

        return response()->json($query->latest()->paginate($perPage));
    }
    public function show(Report $report): JsonResponse
    {
         $report->load([
            'reporter:id,name,email,nim,faculty,study_program',
            'reportedUser:id,name,email,nim,status',
            'product:id,title,price,status,seller_id',
            'product.seller:id,name,email',
            'handler:id,name',
        ]);
        
        return response()->json([
            'data' => $report,
        ]);
}

    public function updateStatus(Request $request, Report $report): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Report::STATUSES)],
        ]);

        $report->update([
            'status' => $validated['status'],
            'handled_by' => $request->user()?->id,
        ]);

        return response()->json([
            'message' => 'Status laporan berhasil diperbarui.',
            'data' => $report->load([
                'reporter:id,name,email',
                'product:id,title,status',
                'reportedUser:id,name,email,status',
                'handler:id,name',
            ]),
        ]);
    }
}