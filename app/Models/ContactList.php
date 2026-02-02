<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ContactList extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        "station_code",
        "email",
        "telephone_no",
        "fax_no",
        "eori_no",
        "airport_code",
        "country",
        "city",
        "address",
        "postal_code",
        "vat_number",
        "notify_party",
        "client_pic_name",
        "client_pic_email",
        "client_pic_telephone",
        "client_pic_fax_no",
        "opp_manager_id",
        "account_pic_name",
        "account_pic_email",
        "account_pic_telephone",
        "account_pic_fax",
        "account_pic_country",
        "account_pic_city",
        "payment_terms",
        "currency_id",
        "billing_address",
        "account_pic_instruction",
        "credit_limit",
        "user_id",
        "unique_id",
        "abbreviation_name",
        "active",
        "country_code",
        "created_by",
        "custom_airport",
        "formatted_address",
        "group_id",
        "key_pic_email",
        "key_pic_fax_no",
        "key_pic_name",
        "key_pic_telephone",
        "lat",
        "lon",
        "updated_by",
        "name",
        "description",
        'contact_email',
        'initial',
        'bank_detail_id',
        'use_billing_currency',
        'hub_id',
    ];

    protected $casts = [
        'opp_manager_id' => 'array',
        'contact_email' => 'array',
        'hub_id' => 'array',
    ];

    public function scopeSearchByName($query, $search)
    {
        return $query->where('name', 'LIKE', '%' . $search . '%');
    }


    public function groupName(): BelongsTo
    {
        return $this->belongsTo(ContactGroup::class, 'group_id');
    }

    public function currencyName(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function oppManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opp_manager_id');
    }

    public function airPortList(): BelongsTo
    {
        return $this->belongsTo(AirportCode::class, 'destination_airport_code', 'id');
    }

    public function airPortCodeList(): BelongsTo
    {
        return $this->belongsTo(AirportCode::class, 'airport_code', 'id');
    }

    public function getStationDetailAttribute(): string
    {
        return $this->station_code . ' (' . $this->name . ')';
    }

    public function getStationCountryDetailAttribute(): string
    {
        return $this->station_code . ' (' . $this->country . ')';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function bankDetail(): BelongsTo
    {
        return $this->belongsTo(BankDetail::class, 'bank_detail_id', 'id');
    }


}
