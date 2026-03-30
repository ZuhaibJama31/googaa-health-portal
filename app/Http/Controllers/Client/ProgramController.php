<?php 

// ── Client ProgramController ──────────────────────────────────
namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Auth::user()->programs()->withPivot('status','start_date','progress_pct')->get();
        return view('client.programs', compact('programs'));
    }
    public function show($id)
    {
        $program = Auth::user()->programs()->findOrFail($id);
        return view('client.programs-show', compact('program'));
    }
    public function log(\Illuminate\Http\Request $request, $id)
    {
        $prog = Auth::user()->programs()->findOrFail($id);
        $prog->pivot->update(['progress_pct' => min(100, $prog->pivot->progress_pct + 5)]);
        return redirect()->back()->with('success','Session logged!');
    }
}
