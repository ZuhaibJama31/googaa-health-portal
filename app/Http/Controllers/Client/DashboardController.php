<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\WellnessScore;
use App\Models\HealthMetric;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $appointments = $user->appointments()
            ->with('practitioner')
            ->where('scheduled_at', '>=', now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $nextAppt = $appointments->first()?->scheduled_at?->format('D d M, H:i');

        $activeProgram = $user->programs()
            ->wherePivot('status', 'active')
            ->first();

        $progress     = $activeProgram?->pivot->progress_pct ?? 0;
        $sessions     = $user->appointments()
            ->whereMonth('scheduled_at', now()->month)
            ->where('status', 'completed')
            ->count();

        $latestScore  = WellnessScore::where('client_id', $user->id)->latest('week_of')->first();
        $wellnessScore = $latestScore?->overall ?? 0;

        $metrics = HealthMetric::where('client_id', $user->id)
            ->orderByDesc('recorded_at')
            ->take(6)
            ->get();

        return view('client.dashboard', compact(
            'appointments', 'nextAppt', 'activeProgram',
            'progress', 'sessions', 'wellnessScore',
            'metrics', 'latestScore'
        ));
    }
}
