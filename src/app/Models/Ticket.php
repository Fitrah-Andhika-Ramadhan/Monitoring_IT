<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'title', 'description', 'system', 'requester',
        'priority', 'status', 'type', 'due_date',
        'started_at', 'completed_at', 'release_version',
        'time_spent_minutes', 'task_category',
    ];

    protected $casts = [
        'due_date'      => 'date',
        'started_at'    => 'datetime',
        'completed_at'  => 'datetime',
    ];

    // ── Scopes ───────────────────────────────────────
    public function scopeActive($q)
    {
        return $q->whereNotIn('status', ['done']);
    }

    public function scopeOverdue($q)
    {
        return $q->where('due_date', '<', now())
                 ->whereNotIn('status', ['done']);
    }

    public function scopeThisMonth($q)
    {
        return $q->whereMonth('created_at', now()->month)
                 ->whereYear('created_at',  now()->year);
    }

    // ── Accessors ────────────────────────────────────
    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date && $this->due_date->isPast()
               && !in_array($this->status, ['done']);
    }

    // ── Helpers ──────────────────────────────────────
    /**
     * Solo mode: status bergerak tanpa perlu approval terpisah.
     * backlog → todo → doing → done
     */
    public function advance(): void
    {
        $flow = ['backlog' => 'todo', 'todo' => 'doing', 'doing' => 'done'];

        if (isset($flow[$this->status])) {
            $next = $flow[$this->status];
            $this->status = $next;

            if ($next === 'doing')  $this->started_at   = now();
            if ($next === 'done')   $this->completed_at = now();

            $this->save();
        }
    }

    // ── Auto-generate ticket code ─────────────────────
    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            if (empty($ticket->code)) {
                $last = static::orderByDesc('id')->first();
                $num  = $last ? (int) filter_var($last->code, FILTER_SANITIZE_NUMBER_INT) + 1 : 1;
                $ticket->code = 'T-' . str_pad($num, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
