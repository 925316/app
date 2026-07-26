<?php

namespace App\Http\Controllers;

use App\Services\LicenseService;
use App\Services\StatisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private readonly LicenseService $licenseService) {}

    /**
     * Show the application dashboard.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get statistics based on user type
        if ($user->isAdmin()) { // Admin
            $stats = StatisticsService::getSystemHealth();
            $recentActivity = StatisticsService::getRecentActivity();
            $databaseStatus = StatisticsService::getDatabaseStatus();

            return view('dashboard.admin-panel', [
                'stats' => $stats,
                'recentActivity' => $recentActivity,
                'databaseStatus' => $databaseStatus,
            ]);
        } else { // Regular user
            $userStats = StatisticsService::getUserStatistics($user->id);
            $activeLicense = $this->licenseService->getActiveLicenseForAccount($user->id);
            $boundDevices = $user->devices()->whereNotNull('bound_at')->whereNull('unbound_at')->count();

            // Format usage time
            $usageTimeFormatted = isset($userStats['usage_hours'])
                ? StatisticsService::formatUsageTime($userStats['usage_hours'])
                : '0h';

            return view('dashboard.user-panel', [
                'userStats' => $userStats,
                'activeLicense' => $activeLicense,
                'boundDevices' => $boundDevices,
                'usageTimeFormatted' => $usageTimeFormatted,
            ]);
        }
    }
}
