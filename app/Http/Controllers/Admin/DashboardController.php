<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Program;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'clients'      => User::clients()->active()->count(),
            'today_appts'  => Appointment::whereDate('scheduled_at', today())->count(),
            'programs'     => Program::where('is_active', true)->count(),
            'revenue'      => Invoice::where('status', 'paid')
                                ->whereMonth('paid_at', now()->month)
                                ->sum('amount'),
        ];

        $appointments = Appointment::with(['client','practitioner'])
            ->whereDate('scheduled_at', today())
            ->orderBy('scheduled_at')
            ->get();

        $clients = User::clients()
            ->with(['appointments' => fn($q) => $q->upcoming()->latest()])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'appointments', 'clients'));
    }
}
