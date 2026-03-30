<?php 

namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class ProfileController extends Controller
{
    public function index()
    {
        return view('client.profile');
    }
    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => "required|email|unique:users,email,{$user->id}",
            'phone'             => 'nullable|string|max:30',
            'date_of_birth'     => 'nullable|date',
            'gender'            => 'nullable|in:male,female,non_binary,prefer_not',
            'address'           => 'nullable|string',
            'emergency_contact' => 'nullable|string',
        ]);
        $user->update($data);
        return redirect()->route('client.profile')->with('success','Profile updated.');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', function($attr,$val,$fail) {
                if (!Hash::check($val, Auth::user()->password)) $fail('Incorrect current password.');
            }],
            'password' => 'required|string|min:8|confirmed',
        ]);
        Auth::user()->update(['password' => Hash::make($request->password)]);
        return redirect()->route('client.profile')->with('success','Password updated.');
    }

    public function download_data(){
        
    }
}