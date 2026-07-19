<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ApiReportController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAdmin($request);

        $query = Activity::with('user');

        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $query->whereBetween('activity_date', [$startDate, $endDate]);

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $activities = $query->orderBy('activity_date', 'asc')->get();

        return response()->json([
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_activities' => $activities->count(),
            'activities' => $activities,
            'export_pdf_url' => route('reports.pdf', $request->all()),
            'export_excel_url' => route('reports.excel', $request->all()),
        ]);
    }

    private function authorizeAdmin(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan. Hanya Admin yang dapat mengakses laporan.');
        }
    }
}
