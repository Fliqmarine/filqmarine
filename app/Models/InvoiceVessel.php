<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceVessel extends Model
{
    protected $fillable = [
        'invoice_id',
        'pre_alert_id',
        'vessel_id',
        'description',
        'amount'
    ];
}
