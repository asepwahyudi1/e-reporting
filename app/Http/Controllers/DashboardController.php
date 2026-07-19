<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalActivities = Activity::count();
        $todayActivities = Activity::whereDate('activity_date', today())->count();
        $monthActivities = Activity::whereMonth('activity_date', now()->month)
            ->whereYear('activity_date', now()->year)
            ->count();
        $totalOfficers = User::where('role', 'petugas')->count();

        $recentActivities = Activity::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Prepare chart data for the current year (supports both SQLite and MySQL/MariaDB)
        $driver = DB::getDriverName();
        $monthExpr = $driver === 'sqlite' 
            ? "strftime('%m', activity_date)" 
            : "DATE_FORMAT(activity_date, '%m')";

        $monthlyCounts = Activity::select(
                DB::raw("$monthExpr as month"),
                DB::raw('count(*) as total')
            )
            ->whereYear('activity_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $chartLabels = [];
        $chartData = [];
        $monthsName = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
            '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
        ];

        foreach ($monthsName as $num => $name) {
            $chartLabels[] = $name;
            $chartData[] = $monthlyCounts[$num] ?? 0;
        }

        return view('dashboard', compact(
            'totalActivities',
            'todayActivities',
            'monthActivities',
            'totalOfficers',
            'recentActivities',
            'chartLabels',
            'chartData'
        ));
    }
}
