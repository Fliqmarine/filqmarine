<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class APExpenseDetail extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
      'ap_expense_id',
      'payment_date',
      'payment_ref_no',
      'payment_amount',
      'payment_bank_code',
    ];

//    public function registerMediaCollections(): void
//    {
//        $this->addMediaCollection('ap_expense_payment');
//    }
}
