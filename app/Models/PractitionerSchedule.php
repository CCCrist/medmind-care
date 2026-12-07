<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PractitionerSchedule extends Model
{
    protected $guarded = [];

    public function practitioner()
    {
        return $this->belongsTo(User::class, 'practitioner_id');
    }
}