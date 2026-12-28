<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UptimeIncident extends Model
{
    use HasFactory;

    protected $fillable = [
        'system', 'description', 'status',
        'duration_minutes', 'occurred_at', 'resolved_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function resolve(): void
    {
        $this->status      = 'closed';
        $this->resolved_at = now();
        $this->duration_minutes = (int) $this->occurred_at->diffInMinutes(now());
        $this->save();
    }
}
