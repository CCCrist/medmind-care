<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrescriptionOrderItem extends Model
{
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(PrescriptionOrder::class, 'prescription_order_id');
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}