<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StaffProfile;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staff = StaffProfile::with(['users', 'appointments'])
            ->orderBy('id', 'asc')
            ->get();

        $users = User::all();

        $staff = User::admins()->orderBy('name')->get();

        return view('admin.staff', compact('staff','users'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.staff_create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'        => 'required|exists:users,id|unique:staff_profiles,user_id',
            'specialisation' => 'required|string|max:255',
            'qualifications' => 'required|string|max:255',
            'bio'            => 'required|string',
        ]);

        StaffProfile::create($data);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff created successfully.');
    }

    public function edit($id)
    {
        $staff = StaffProfile::findOrFail($id);
        $users = User::all();

        return view('admin.staff_edit', compact('staff', 'users'));
    }

    public function update(Request $request, $id)
    {
        $staff = StaffProfile::findOrFail($id);

        $data = $request->validate([
            'user_id'        => 'required|exists:users,id|unique:staff_profiles,user_id,' . $staff->id,
            'specialisation' => 'required|string|max:255',
            'qualifications' => 'required|string|max:255',
            'bio'            => 'required|string',
        ]);

        $staff->update($data);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff updated successfully.');
    }

    public function destroy($id)
    {
        $staff = StaffProfile::findOrFail($id);
        $staff->delete();

        return redirect()->back()
            ->with('success', 'Staff deleted successfully.');
    }
}