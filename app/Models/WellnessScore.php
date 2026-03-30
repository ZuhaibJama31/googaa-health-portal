<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WellnessScore extends Model
{
    protected $fillable = ['client_id','week_of','nutrition','activity','sleep','mental','overall'];
    protected $casts    = ['week_of'=>'date'];

    public function client() { return $this->belongsTo(User::class,'client_id'); }

    public function recalcOverall(): void
    {
        $this->overall = (int) round(($this->nutrition + $this->activity + $this->sleep + $this->mental) / 4);
        $this->save();
    }
}
