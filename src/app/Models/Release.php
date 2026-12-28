<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Release extends Model
{
    use HasFactory;

    protected $fillable = [
        'version', 'system', 'type', 'status',
        'step_unit_test', 'step_staging', 'step_approved',
        'step_deployed', 'step_release_notes', 'step_docs_updated',
        'git_tag', 'notes', 'ticket_ids', 'deployed_at',
    ];

    protected $casts = [
        'ticket_ids'    => 'array',
        'deployed_at'   => 'datetime',
        'step_unit_test'      => 'boolean',
        'step_staging'        => 'boolean',
        'step_approved'       => 'boolean',
        'step_deployed'       => 'boolean',
        'step_release_notes'  => 'boolean',
        'step_docs_updated'   => 'boolean',
    ];

    /**
     * Solo mode: step_approved selalu true — tidak perlu tunggu orang lain.
     * Semua langkah pipeline dijalankan dan dicentang oleh Fitrah sendiri.
     */
    protected static function booted(): void
    {
        static::creating(function (Release $release) {
            $release->step_approved = true; // solo mode: auto-approved
        });
    }

    // Persentase checklist selesai
    public function getProgressAttribute(): int
    {
        $steps = [
            $this->step_unit_test, $this->step_staging,
            $this->step_approved,  $this->step_deployed,
            $this->step_release_notes, $this->step_docs_updated,
        ];
        $done = count(array_filter($steps));
        return (int) round(($done / 6) * 100);
    }

    public function scopeThisMonth($q)
    {
        return $q->whereMonth('created_at', now()->month)
                 ->whereYear('created_at',  now()->year);
    }
}
