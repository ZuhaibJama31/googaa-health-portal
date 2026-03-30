<?php
// ============================================================
// Admin: ClientController
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = User::clients()
            ->with(['programs','appointments' => fn($q)=>$q->upcoming()])
            ->when($request->search, fn($q,$s)=>$q->where('name','like',"%$s%")->orWhere('email','like',"%$s%"))
            ->when($request->status, fn($q,$s)=>$q->where('is_active',$s==='active'))
            ->when($request->program_id, fn($q,$p)=>$q->whereHas('programs',fn($pq)=>$pq->where('programs.id',$p)))
            ->latest()->paginate(20);

        $programs = Program::where('is_active', true)->get();
        return view('admin.clients.index', compact('clients','programs'));
    }

    public function create()
    {
        $programs = Program::where('is_active', true)->get();
        return view('admin.clients.form', compact('programs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|string|min:8',
            'phone'             => 'nullable|string|max:30',
            'date_of_birth'     => 'nullable|date',
            'gender'            => 'nullable|in:male,female,non_binary,prefer_not',
            'address'           => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'medical_notes'     => 'nullable|string',
            'is_active'         => 'nullable|boolean',
        ]);

        $user = User::create([
            ...$data,
            'role'      => 'client',
            'password'  => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->program_id) {
            $user->programs()->attach($request->program_id, [
                'status'     => 'active',
                'start_date' => $request->start_date ?? today(),
            ]);
        }

        return redirect()->route('admin.clients')->with('success', "Client {$user->name} created successfully.");
    }

    public function show($id)
    {
        $client = User::clients()
            ->with(['appointments.practitioner','programs','healthMetrics','invoices'])
            ->findOrFail($id);
        return view('admin.clients.show', compact('client'));
    }

    public function edit($id)
    {
        $client   = User::clients()->findOrFail($id);
        $programs = Program::where('is_active', true)->get();
        return view('admin.clients.form', compact('client','programs'));
    }

    public function update(Request $request, $id)
    {
        $client = User::clients()->findOrFail($id);
        $data   = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => "required|email|unique:users,email,{$id}",
            'phone'             => 'nullable|string|max:30',
            'date_of_birth'     => 'nullable|date',
            'gender'            => 'nullable|in:male,female,non_binary,prefer_not',
            'address'           => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'medical_notes'     => 'nullable|string',
        ]);

        $client->update([
            ...$data,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.clients.show', $id)->with('success', 'Client updated successfully.');
    }

    public function destroy($id)
    {
        $client = User::clients()->findOrFail($id);
        $name   = $client->name;
        $client->delete();
        return redirect()->route('admin.clients')->with('success', "{$name} removed.");
    }
}
