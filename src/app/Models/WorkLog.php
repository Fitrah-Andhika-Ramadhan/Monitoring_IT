<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'log_date', 'activity', 'task_category',
        'duration_minutes', 'ticket_code', 'confirmed',
    ];

    protected $casts = [
        'log_date'  => 'date',
        'confirmed' => 'boolean',
    ];

    // Label nama kategori tugas 1-9
    public static array $categoryLabels = [
        1 => 'Pengembangan fitur',
        2 => 'Pemeliharaan & bug fix',
        3 => 'Keamanan aplikasi & PDP',
        4 => 'Integrasi & API',
        5 => 'Manajemen database',
        6 => 'Testing & rilis',
        7 => 'Dokumentasi',
        8 => 'Dukungan pengguna',
        9 => 'Hosting & server',
    ];

    public function getCategoryLabelAttribute(): string
    {
        return self::$categoryLabels[$this->task_category] ?? "Kategori {$this->task_category}";
    }

    public function getDurationHoursAttribute(): float
    {
        return round($this->duration_minutes / 60, 1);
    }

    public function scopeToday($q)
    {
        return $q->where('log_date', today());
    }

    public function scopeThisMonth($q)
    {
        return $q->whereMonth('log_date', now()->month)
                 ->whereYear('log_date',  now()->year);
    }
}
