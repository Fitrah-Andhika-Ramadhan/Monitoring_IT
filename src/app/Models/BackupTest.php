<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BackupTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'system', 'result', 'duration_seconds',
        'tested_at', 'tested_by', 'notes',
    ];

    protected $casts = [
        'tested_at' => 'date',
    ];

    public function getDurationFormattedAttribute(): string
    {
        $m = intdiv($this->duration_seconds, 60);
        $s = $this->duration_seconds % 60;
        return "{$m}m {$s}s";
    }

    public function scopeThisQuarter($q)
    {
        return $q->whereBetween('tested_at', [
            now()->firstOfQuarter(),
            now()->lastOfQuarter(),
        ]);
    }
}
