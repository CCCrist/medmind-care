<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientPolicy extends Model
{
    protected $guarded = [];

    protected $casts = [
        'valid_until' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function provider()
    {
        return $this->belongsTo(InsuranceProvider::class, 'insurance_provider_id');
    }

    public function claims()
    {
        return $this->hasMany(InsuranceClaim::class);
    }

    public function isEligible(int $amount = 0): bool
    {
        return $this->status === 'active'
            && $this->valid_until->isFuture()
            && $this->remaining_limit >= $amount;
    }
}