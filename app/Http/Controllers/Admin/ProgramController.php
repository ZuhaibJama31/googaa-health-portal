<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::withCount('clients')->get();
        return view('admin.programs.index', compact('programs'));
    }
    public function create()
    {
        return view('admin.programs.form');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'category'       => 'required|string',
            'duration_weeks' => 'required|integer|min:1|max:52',
            'max_clients'    => 'required|integer|min:1',
            'price'          => 'required|numeric|min:0',
            'is_active'      => 'nullable|boolean',
        ]);
        Program::create([...$data,'is_active'=>$request->boolean('is_active',true)]);
        return redirect()->route('admin.programs')->with('success','Program created.');
    }
    public function show($id)
    {
        $program = Program::with(['clients'])->findOrFail($id);
        return view('admin.programs.show', compact('program'));
    }
    public function update(Request $request, $id)
    {
        $prog = Program::findOrFail($id);
        $prog->update($request->validate([
            'name'=>'required','description'=>'nullable','category'=>'required',
            'duration_weeks'=>'required|integer','max_clients'=>'required|integer',
            'price'=>'required|numeric',
        ]));
        return redirect()->back()->with('success','Program updated.');
    }
}




