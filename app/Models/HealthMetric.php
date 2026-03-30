<?php
// ── HealthMetric model ────────────────────────────────────────
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HealthMetric extends Model
{
    protected $fillable = [
        'client_id','recorded_at','weight_kg','height_cm','bmi',
        'blood_pressure','resting_hr','sleep_hours','energy_level','mood_score','notes',
    ];
    protected $casts = ['recorded_at'=>'date','weight_kg'=>'decimal:2','bmi'=>'decimal:1'];

    public function client() { return $this->belongsTo(User::class,'client_id'); }

    public function getBmiCategoryAttribute(): string
    {
        if (!$this->bmi) return 'Unknown';
        return match(true) {
            $this->bmi < 18.5 => 'Underweight',
            $this->bmi < 25   => 'Normal',
            $this->bmi < 30   => 'Overweight',
            default           => 'Obese',
        };
    }
}
