<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ? \Carbon\Carbon::parse($request->date) : today();

        $appointments = Appointment::with(['client','practitioner'])
            ->whereDate('scheduled_at', $date)
            ->orderBy('scheduled_at')
            ->get();

        $upcoming = Appointment::with(['client','practitioner'])
            ->where('scheduled_at', '>=', now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at')
            ->take(15)
            ->get();

        $weekCount   = Appointment::whereBetween('scheduled_at',[now()->startOfWeek(),now()->endOfWeek()])->count();
        $pendingCount = Appointment::where('status','pending')->count();

        $clientList = User::clients()->active()->orderBy('name')->get();
        $staff      = User::admins()->orderBy('name')->get();

        return view('admin.appointments', compact('appointments','upcoming','weekCount','pendingCount','clientList','staff','date'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'       => 'required|exists:users,id',
            'practitioner_id' => 'required|exists:users,id',
            'type'            => 'required|string',
            'scheduled_at'    => 'required|date|after:now',
            'duration_minutes'=> 'nullable|integer|in:30,45,60,90,120',
            'notes'           => 'nullable|string',
        ]);

        Appointment::create([
            ...$data,
            'status'           => 'confirmed',
            'duration_minutes' => $data['duration_minutes'] ?? 60,
        ]);

        return redirect()->back()->with('success', 'Appointment booked.');
    }

    public function update(Request $request, $id)
    {
        $appt = Appointment::findOrFail($id);
        $appt->update($request->only(['status','notes','scheduled_at']));
        return redirect()->back()->with('success', 'Appointment updated.');
    }

    public function destroy($id)
    {
        Appointment::findOrFail($id)->update(['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Appointment cancelled.');
    }
}
