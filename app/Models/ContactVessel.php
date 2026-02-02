<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ContactVessel extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'updated_by',
        'created_by',
        'active',
        'billing_address',
        'budget',
        'built_year',
        'client_pic_email',
        'client_pic_name',
        'client_pic_telephone',
        'contact_list_id',
        'currency_id',
        'email',
        'frequency',
        'imo_no',
        'renamed_vessel_name',
        'ship_desc',
        'ship_id',
        'ship_label',
        'slug',
        'supt_email',
        'supt_name',
        'supt_telephone',
        'telephone',
        'vessel_code',
        'vessel_flag',
        'vessel_name',
        'vessel_type',
        'same_as_address',
        'key_account_manager_id'
    ];

    function registerMediaCollections():void
    {
        $this
            ->addMediaCollection('vessel_registry')
            ->singleFile();
        $this
            ->addMediaCollection('load_line_certificate')
            ->singleFile();
    }

//    public function getVesselDetailAttribute(): string
//    {
//        if($this->clientName and $this->clientName->name) {
//            return $this->vessel_name . ' (' . $this->clientName->name . ')';
//        }
//        return '';
//    }

    public function getVesselDetailAttribute(): string
    {
        // Always have vessel name as base
        $vesselName = (string) $this->vessel_name;

        // If user is Agent OR Client → show only vessel name
        if (
            auth()->check() &&
            (auth()->user()->hasRole('Agent') || auth()->user()->hasRole('Client'))
        ) {
            return $vesselName;
        }

        // For all other roles → show vessel + client name
        if ($this->clientName && $this->clientName->name) {
            return $vesselName . ' (' . $this->clientName->name . ')';
        }

        // Fallback (must always return string)
        return $vesselName;
    }





    public function clientName(): BelongsTo
    {
        return $this->belongsTo(ContactList::class, 'contact_list_id', 'id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function keyAccountManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'key_account_manager_id', 'id');
    }
}
