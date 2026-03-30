<?php 

// ── Program model ─────────────────────────────────────────────
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = ['name','description','category','duration_weeks','max_clients','price','is_active'];
    protected $casts    = ['is_active'=>'boolean','price'=>'decimal:2'];

    public function clients()
    {
        return $this->belongsToMany(User::class,'client_programs')
            ->withPivot('status','start_date','progress_pct')->withTimestamps();
    }
    public function appointments() { return $this->hasMany(Appointment::class); }

    public function getOccupancyPctAttribute(): int
    {
        if (!$this->max_clients) return 0;
        return (int) round($this->clients()->wherePivot('status','active')->count() / $this->max_clients * 100);
    }
}
