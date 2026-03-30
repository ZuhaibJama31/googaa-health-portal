<?php
// ── Client AppointmentController ──────────────────────────────
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\{Appointment, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $upcoming = $user->appointments()->with('practitioner')
            ->where('scheduled_at','>=',now())->where('status','!=','cancelled')
            ->orderBy('scheduled_at')->get();
        $past = $user->appointments()->with('practitioner')
            ->where('scheduled_at','<',now())->orderByDesc('scheduled_at')->take(20)->get();
        $staff = User::admins()->orderBy('name')->get();
        return view('client.appointments', compact('upcoming','past','staff'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'            => 'required|string',
            'practitioner_id' => 'nullable|exists:users,id',
            'scheduled_at'    => 'required|date|after:'.now()->addHours(24),
            'notes'           => 'nullable|string|max:500',
        ]);
        Appointment::create([
            ...$data,
            'client_id' => Auth::id(),
            'status'    => 'pending',
            'duration_minutes' => 60,
        ]);
        return redirect()->route('client.appointments')->with('success','Appointment requested. We will confirm shortly.');
    }

    public function destroy($id)
    {
        $appt = Auth::user()->appointments()->findOrFail($id);
        $appt->update(['status'=>'cancelled','cancellation_reason'=>'Cancelled by client']);
        return redirect()->route('client.appointments')->with('success','Appointment cancelled.');
    }
}
