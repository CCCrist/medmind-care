<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsuranceClaim extends Model
{
    protected $guarded = [];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function prescriptionOrder()
    {
        return $this->belongsTo(PrescriptionOrder::class);
    }

    public function policy()
    {
        return $this->belongsTo(PatientPolicy::class, 'patient_policy_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}