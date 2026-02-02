<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockFollowUpMail extends Model
{
    protected $fillable = [
        'stock_id',
        'user_id',
        'reminder_date',
        'reminder',
        'send_to',
        'cc_mail',
        'subject',
        'content',
    ];
}
