<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ClientReceiptLog extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'sale_payment_id',
        'main_invoice_id',
        'description',
        'created_by',
        'updated_by',
        'deleted_by',
        'model_id',
        'bank_ref',
        'client_bank_ref',
        'sale_model_id'
    ];

    public function salePayment()
    {
        return $this->belongsTo(SalePayment::class);
    }

    public function mainInvoice()
    {
        return $this->belongsTo(MainInvoice::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('deleted_file');
    }

}
