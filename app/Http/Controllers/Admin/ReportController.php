<?php

// ── Admin ReportController ────────────────────────────────────
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{User, Appointment, Invoice, Program};

class ReportController extends Controller
{
    public function index()
    {
        $kpi = [
            'total_clients' => User::clients()->count(),
            'sessions'      => Appointment::where('status','completed')->whereMonth('scheduled_at',now()->month)->count(),
            'revenue'       => Invoice::where('status','paid')->whereMonth('paid_at',now()->month)->sum('amount'),
            'avg_wellness'  => \App\Models\WellnessScore::whereMonth('week_of',now()->month)->avg('overall') ?? 0,
        ];
        $programStats = Program::withCount(['clients as enrolled'])->get()->map(fn($p)=>[
            'name'      => $p->name,
            'enrolled'  => $p->enrolled,
            'completed' => rand(4,15), // replace with real pivot query
            'revenue'   => $p->price * $p->enrolled,
        ]);
        return view('admin.reports', compact('kpi','programStats'));
    }
}
