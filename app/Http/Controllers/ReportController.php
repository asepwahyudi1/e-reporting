<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use App\Exports\ActivitiesExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Activity::with('user', 'images');

        // Apply filters
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        $query->whereBetween('activity_date', [$startDate, $endDate]);

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('created_by')) {
            $query->where('created_by', $request->input('created_by'));
        }

        $activities = $query->orderBy('activity_date', 'asc')->get();
        $users = User::where('role', 'petugas')->get();

        return view('reports.index', compact('activities', 'users', 'startDate', 'endDate'));
    }

    public function exportPdf(Request $request)
    {
        $this->authorizeAdmin();

        $query = Activity::with('user', 'images');

        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));
        
        $query->whereBetween('activity_date', [$startDate, $endDate]);

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('created_by')) {
            $query->where('created_by', $request->input('created_by'));
        }

        $activities = $query->orderBy('activity_date', 'asc')->get();

        $pdf = Pdf::loadView('reports.pdf', compact('activities', 'startDate', 'endDate'));
        return $pdf->download("Laporan_Kegiatan_SPPG_{$startDate}_to_{$endDate}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $this->authorizeAdmin();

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

        if ($request->filled('created_by')) {
            $query->where('created_by', $request->input('created_by'));
        }

        $activities = $query->orderBy('activity_date', 'asc')->get();

        return Excel::download(new ActivitiesExport($activities), "Laporan_Kegiatan_SPPG_{$startDate}_to_{$endDate}.xlsx");
    }

    private function authorizeAdmin()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan. Hanya Admin yang dapat mengakses laporan.');
        }
    }
}
