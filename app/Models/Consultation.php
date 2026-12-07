<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $guarded = [];
    public function triageAssessment() { return $this->belongsTo(TriageAssessment::class, 'triage_id'); }
    public function patient() { return $this->belongsTo(User::class, 'patient_id'); }
    public function practitioner() { return $this->belongsTo(User::class, 'practitioner_id'); }
    public function messages() { return $this->hasMany(ConsultationMessage::class)->orderBy('created_at'); }
}