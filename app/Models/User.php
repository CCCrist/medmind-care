<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'institution_id', 'name', 'email', 'password',
        'role', 'segment', 'quota_used_this_month',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function institution() { return $this->belongsTo(Institution::class); }
    public function practitionerProfile() { return $this->hasOne(PractitionerProfile::class); }
    public function patientConsultations() { return $this->hasMany(Consultation::class, 'patient_id'); }
    public function practitionerConsultations() { return $this->hasMany(Consultation::class, 'practitioner_id'); }
    
    public function schedules()
    {
    return $this->hasMany(PractitionerSchedule::class, 'practitioner_id');
    }

    public function insurancePolicies()
    {
        return $this->hasMany(PatientPolicy::class);
    }

    public function prescriptionOrders()
    {
        return $this->hasMany(PrescriptionOrder::class, 'patient_id');
    }

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }
}