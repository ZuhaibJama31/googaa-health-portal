<?php 

namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use App\Models\HealthMetric;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthController extends Controller
{
    public function index()
    {
        $metrics  = HealthMetric::where('client_id', Auth::id())->orderByDesc('recorded_at')->get();
        $avgSleep = round($metrics->avg('sleep_hours'), 1);
        return view('client.health', compact('metrics','avgSleep'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'recorded_at'    => 'required|date',
            'weight_kg'      => 'nullable|numeric|min:20|max:300',
            'height_cm'      => 'nullable|numeric|min:100|max:250',
            'bmi'            => 'nullable|numeric',
            'blood_pressure' => 'nullable|string|max:10',
            'resting_hr'     => 'nullable|integer|min:30|max:220',
            'sleep_hours'    => 'nullable|numeric|min:0|max:24',
            'energy_level'   => 'nullable|integer|min:1|max:10',
            'mood_score'     => 'nullable|integer|min:1|max:10',
            'notes'          => 'nullable|string|max:500',
        ]);

        // auto-calculate BMI if not provided
        if (!empty($data['weight_kg']) && !empty($data['height_cm']) && empty($data['bmi'])) {
            $h = $data['height_cm'] / 100;
            $data['bmi'] = round($data['weight_kg'] / ($h * $h), 1);
        }

        HealthMetric::updateOrCreate(
            ['client_id'=>Auth::id(),'recorded_at'=>$data['recorded_at']],
            array_merge($data, ['client_id'=>Auth::id()])
        );

        return redirect()->route('client.health')->with('success','Health metrics saved.');
    }
}