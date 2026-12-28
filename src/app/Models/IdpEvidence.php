<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IdpEvidence extends Model
{
    use HasFactory;

    protected $table = 'idp_evidences';

    protected $fillable = [
        'idp_stage_id', 'title', 'file_path', 'status',
        'submitted_at', 'verified_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'verified_at'  => 'datetime',
    ];

    public function stage()
    {
        return $this->belongsTo(IdpStage::class, 'idp_stage_id');
    }

    /**
     * Solo mode: Fitrah bisa langsung verify buktinya sendiri.
     */
    public function selfVerify(): void
    {
        $this->status      = 'verified';
        $this->verified_at = now();
        $this->save();

        // Coba buka gate stage setelah verify
        $this->stage->tryOpenGate();
    }
}
