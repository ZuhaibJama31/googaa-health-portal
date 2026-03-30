<?php
// ── Appointment model ─────────────────────────────────────────
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id','practitioner_id','program_id','type',
        'scheduled_at','duration_minutes','status','notes','cancellation_reason',
    ];
    protected $casts = ['scheduled_at'=>'datetime'];

    public function client()       { return $this->belongsTo(User::class,'client_id'); }
    public function practitioner() { return $this->belongsTo(User::class,'practitioner_id'); }
    public function program()      { return $this->belongsTo(Program::class); }
    public function staff()      {
         return $this->belongsTo(StaffProfile::class, 'practitioner_id'); 
         }

    public function scopeUpcoming($query) { return $query->where('scheduled_at','>=',now())->where('status','!=','cancelled'); }
    public function scopeForDate($query,$date) { return $query->whereDate('scheduled_at',$date); }
}