<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'client_id','invoice_number','amount','status',
        'issued_at','due_at','paid_at','payment_method','line_items',
    ];
    protected $casts = [
        'issued_at' => 'date',
        'due_at'    => 'date',
        'paid_at'   => 'date',
        'amount'    => 'decimal:2',
        'line_items'=> 'array',
    ];

    public function client() { return $this->belongsTo(User::class,'client_id'); }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'sent' && $this->due_at->isPast();
    }

    protected static function booted(): void
    {
        static::creating(function ($inv) {
            if (!$inv->invoice_number) {
                $inv->invoice_number = 'GH-'.now()->format('Y').'-'.str_pad(\App\Models\Invoice::count()+1, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
