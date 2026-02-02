<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeStockFollowUpMail extends Model
{
    protected $fillable = [
        'ge_stock_id',
        'type',
        'user_id',
        'reminder_date',
        'reminder',
        'send_to',
        'cc_mail',
        'subject',
        'content',
    ];
}
