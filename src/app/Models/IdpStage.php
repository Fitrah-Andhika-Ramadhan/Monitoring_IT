<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IdpStage extends Model
{
    use HasFactory;

    protected $table = 'idp_stages';

    protected $fillable = [
        'stage_number', 'label', 'period', 'status',
        'activities', 'gate_description', 'gate_open',
    ];

    protected $casts = [
        'activities' => 'array',
        'gate_open'  => 'boolean',
    ];

    public function evidences()
    {
        return $this->hasMany(IdpEvidence::class);
    }

    /**
     * Solo mode: buka gate sendiri setelah semua bukti diunggah.
     * Tidak butuh approval orang lain.
     */
    public function tryOpenGate(): bool
    {
        $allVerified = $this->evidences()
            ->where('status', '!=', 'verified')
            ->doesntExist();

        if ($allVerified && !$this->gate_open) {
            $this->gate_open = true;
            $this->status    = 'done';
            $this->save();
            return true;
        }
        return false;
    }
}
