<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrescriptionOrder extends Model
{
    protected $guarded = [];

    protected $casts = [
        'dispensed_at' => 'datetime',
    ];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function items()
    {
        return $this->hasMany(PrescriptionOrderItem::class);
    }

    public function insuranceClaim()
    {
        return $this->hasOne(InsuranceClaim::class);
    }
}