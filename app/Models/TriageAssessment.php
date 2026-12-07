<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TriageAssessment extends Model
{
    protected $guarded = [];
    protected $casts = [
        'raw_answers' => 'array',
        'probability_json' => 'array',
        'is_red_flag' => 'boolean',
    ];
    public function patient() { return $this->belongsTo(User::class, 'patient_id'); }
    public function consultation() { return $this->hasOne(Consultation::class, 'triage_id'); }
}