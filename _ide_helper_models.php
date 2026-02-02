<?php

// @formatter:off
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * App\Models\AirportCode
 *
 * @property int $id
 * @property string|null $city_name
 * @property string|null $airport_code
 * @property string|null $airport_name
 * @property string|null $country_name
 * @property string|null $country_abbreviation
 * @property string|null $world_area_code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $airport_code_name
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode query()
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereAirportCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereAirportName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereCityName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereCountryAbbreviation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereCountryName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AirportCode whereWorldAreaCode($value)
 */
	class AirportCode extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Cargo
 *
 * @property int $id
 * @property string|null $cargo_name
 * @property string|null $description
 * @property string|null $hsn_code
 * @property int $active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo query()
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereCargoName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereHsnCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Cargo whereUpdatedBy($value)
 */
	class Cargo extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ContactGroup
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $prefix
 * @property string $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup wherePrefix($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactGroup whereUpdatedAt($value)
 */
	class ContactGroup extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ContactList
 *
 * @property int $id
 * @property string|null $unique_id
 * @property int|null $user_id
 * @property int|null $group_id
 * @property string|null $name
 * @property string|null $abbreviation_name
 * @property string|null $station_code
 * @property string|null $email
 * @property string|null $telephone_no
 * @property string|null $fax_no
 * @property string|null $country
 * @property string|null $country_code
 * @property string|null $city
 * @property string|null $address
 * @property string|null $postal_code
 * @property string|null $client_pic_name
 * @property string|null $client_pic_email
 * @property string|null $client_pic_telephone
 * @property string|null $client_pic_fax_no
 * @property string|null $account_pic_name
 * @property string|null $account_pic_email
 * @property string|null $account_pic_telephone
 * @property string|null $account_pic_fax
 * @property string|null $eori_no
 * @property string|null $custom_airport
 * @property string|null $airport_code
 * @property string|null $billing_address
 * @property string|null $payment_terms
 * @property int|null $currency_id
 * @property string|null $notify_party
 * @property string|null $vat_number
 * @property string|null $account_pic_country
 * @property string|null $account_pic_city
 * @property string|null $account_pic_instruction
 * @property string|null $credit_limit
 * @property string|null $key_pic_name
 * @property string|null $key_pic_email
 * @property string|null $key_pic_telephone
 * @property string|null $key_pic_fax_no
 * @property int|null $opp_manager_id
 * @property int|null $active
 * @property string|null $lat
 * @property string|null $lon
 * @property string|null $formatted_address
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Currency|null $currencyName
 * @property-read \App\Models\ContactGroup|null $groupName
 * @property-read \App\Models\User|null $oppManager
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList query()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAbbreviationName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAccountPicCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAccountPicCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAccountPicEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAccountPicFax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAccountPicInstruction($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAccountPicName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAccountPicTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereAirportCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereBillingAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereClientPicEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereClientPicFaxNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereClientPicName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereClientPicTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereCountryCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereCreditLimit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereCustomAirport($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereEoriNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereFaxNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereFormattedAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereKeyPicEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereKeyPicFaxNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereKeyPicName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereKeyPicTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereLon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereNotifyParty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereOppManagerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList wherePaymentTerms($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereStationCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereTelephoneNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereUniqueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactList whereVatNumber($value)
 */
	class ContactList extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ContactVessel
 *
 * @property int $id
 * @property int $contact_list_id
 * @property string|null $vessel_code
 * @property string|null $vessel_name
 * @property string|null $slug
 * @property string|null $email
 * @property string|null $telephone
 * @property string|null $imo_no
 * @property string|null $ship_id
 * @property string|null $ship_label
 * @property string|null $ship_desc
 * @property string|null $vessel_flag
 * @property int|null $vessel_type
 * @property string|null $built_year
 * @property string|null $budget
 * @property int|null $currency_id
 * @property string|null $frequency
 * @property string|null $client_pic_name
 * @property string|null $client_pic_email
 * @property string|null $client_pic_telephone
 * @property string|null $supt_name
 * @property string|null $supt_email
 * @property string|null $supt_telephone
 * @property string|null $renamed_vessel_name
 * @property string|null $billing_address
 * @property int|null $active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ContactList|null $clientName
 * @property-read \App\Models\Currency|null $currency
 * @property-read string $vessel_detail
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel query()
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereBillingAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereBudget($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereBuiltYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereClientPicEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereClientPicName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereClientPicTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereContactListId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereFrequency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereImoNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereRenamedVesselName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereShipDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereShipId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereShipLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereSuptEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereSuptName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereSuptTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereVesselCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereVesselFlag($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereVesselName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContactVessel whereVesselType($value)
 */
	class ContactVessel extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\Currency
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $code
 * @property string|null $country
 * @property string|null $currency
 * @property string|null $symbol
 * @property int $active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $currency_detail
 * @method static \Illuminate\Database\Eloquent\Builder|Currency newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Currency newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Currency query()
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereSymbol($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereUpdatedBy($value)
 */
	class Currency extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\CurrencyRate
 *
 * @property int $id
 * @property string|null $quote_currency
 * @property float|null $convertion_rate
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Currency|null $quoteCurrency
 * @method static \Illuminate\Database\Eloquent\Builder|CurrencyRate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CurrencyRate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CurrencyRate query()
 * @method static \Illuminate\Database\Eloquent\Builder|CurrencyRate whereConvertionRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CurrencyRate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CurrencyRate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CurrencyRate whereQuoteCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CurrencyRate whereUpdatedAt($value)
 */
	class CurrencyRate extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\EmailAlert
 *
 * @property int $id
 * @property int|null $manifest_id
 * @property int|null $pre_alert_id
 * @property int|null $stock_entry_id
 * @property string|null $reply_to
 * @property string|null $send_to
 * @property string|null $cc_mail
 * @property string|null $subject
 * @property string|null $content
 * @property int $is_from_manifest
 * @property int $is_from_pre_alert
 * @property int $is_from_manifest_remainder
 * @property int $is_from_stock_remainder
 * @property int $is_from_prealert_remainder
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert query()
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereCcMail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereIsFromManifest($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereIsFromManifestRemainder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereIsFromPreAlert($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereIsFromPrealertRemainder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereIsFromStockRemainder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereManifestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert wherePreAlertId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereReplyTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereSendTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereStockEntryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereSubject($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmailAlert whereUpdatedBy($value)
 */
	class EmailAlert extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\Invoice
 *
 * @property int $id
 * @property string|null $temp_invoice_no
 * @property int|null $client_id
 * @property array|null $vessel_id
 * @property string|null $invoice_date
 * @property string|null $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\InvoiceDetail[] $invoiceDetails
 * @property-read int|null $invoice_details_count
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\PreAlertVendor[] $preAlertVendors
 * @property-read int|null $pre_alert_vendors_count
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice query()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereInvoiceDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereTempInvoiceNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereVesselId($value)
 */
	class Invoice extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\InvoiceDetail
 *
 * @property int $id
 * @property int|null $invoice_id
 * @property int|null $pre_alert_id
 * @property string|null $description
 * @property string|null $currency
 * @property string|null $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail wherePreAlertId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceDetail whereUpdatedAt($value)
 */
	class InvoiceDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\InvoiceVessel
 *
 * @property int $id
 * @property int|null $invoice_id
 * @property int|null $pre_alert_id
 * @property int|null $vessel_id
 * @property string|null $description
 * @property string|null $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel query()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel wherePreAlertId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceVessel whereVesselId($value)
 */
	class InvoiceVessel extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\MainInvoice
 *
 * @property int $id
 * @property int|null $invoice_id
 * @property int|null $client_id
 * @property string|null $vessel_id
 * @property string|null $invoice_no
 * @property string|null $customer_ref_no
 * @property string|null $payment_terms
 * @property string|null $invoice_date
 * @property string|null $due_date
 * @property string|null $recipient
 * @property string|null $notes
 * @property string|null $hub_amount
 * @property string|null $client_amount
 * @property string|null $invoice_amount
 * @property string|null $invoice_currency
 * @property string|null $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\SubInvoice[] $subInvoices
 * @property-read int|null $sub_invoices_count
 * @property-read \App\Models\ContactVessel|null $vessel
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice query()
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereClientAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereCustomerRefNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereHubAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereInvoiceAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereInvoiceCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereInvoiceDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereInvoiceNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice wherePaymentTerms($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereRecipient($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MainInvoice whereVesselId($value)
 */
	class MainInvoice extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Manifest
 *
 * @property int $id
 * @property string|null $manifest_code
 * @property int|null $quote_id
 * @property int|null $client_id
 * @property array|null $vessel_id
 * @property int|null $station_code
 * @property int|null $consignee_id
 * @property string|null $consignee_airport_code
 * @property string|null $activation
 * @property string|null $deadline
 * @property array|null $mode_of_arrival
 * @property int $is_quote_request
 * @property string|null $agent_instruction
 * @property string|null $customer_po_ref
 * @property int $is_request_approved
 * @property string|null $status
 * @property string|null $notify_party
 * @property string|null $mail_pdf_token
 * @property int $is_remainder_mail_sent
 * @property int $remainder_count
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ContactList|null $client
 * @property-read \App\Models\ContactList|null $consignee_details
 * @property-read \App\Models\ContactList|null $country
 * @property-read \App\Models\Currency|null $currencyName
 * @property-read \App\Models\AirportCode|null $destinationAirport
 * @property-read Manifest|null $manifestId
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read \App\Models\QuoteRequest|null $quote
 * @property-read Manifest|null $remainderId
 * @property-read \App\Models\ContactList|null $stationCode
 * @property-read \App\Models\ContactVessel|null $vessel
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest query()
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereActivation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereAgentInstruction($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereConsigneeAirportCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereConsigneeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereCustomerPoRef($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereIsQuoteRequest($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereIsRemainderMailSent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereIsRequestApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereMailPdfToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereManifestCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereModeOfArrival($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereNotifyParty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereQuoteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereRemainderCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereStationCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Manifest whereVesselId($value)
 */
	class Manifest extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\ManifestDetail
 *
 * @property int $id
 * @property int|null $manifest_id
 * @property int|null $contact_list_id
 * @property int|null $contact_vessel_id
 * @property int|null $stock_entry_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\StockEntry|null $stockEntry
 * @property-read \App\Models\ContactVessel|null $vesselName
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail whereContactListId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail whereContactVesselId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail whereManifestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail whereStockEntryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestDetail whereUpdatedAt($value)
 */
	class ManifestDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ManifestRevision
 *
 * @property int $id
 * @property int|null $manifest_id
 * @property string|null $revision
 * @property string|null $comment
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision query()
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision whereManifestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision whereRevision($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ManifestRevision whereUpdatedBy($value)
 */
	class ManifestRevision extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\PreAlert
 *
 * @property int $id
 * @property string|null $pre_alert_code
 * @property int|null $manifest_id
 * @property int|null $quote_id
 * @property string|null $temp_inv_no
 * @property int|null $client_id
 * @property array|null $vessel_id
 * @property string|null $pre_alert_number
 * @property string|null $pre_alert_name
 * @property string|null $pre_alert_etd
 * @property string|null $pre_alert_eta
 * @property string|null $status
 * @property string|null $stage_status
 * @property string|null $comment
 * @property int|null $parent_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ContactList|null $client
 * @property-read \App\Models\Manifest|null $manifest
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\PreAlertDetail[] $preAlertDetails
 * @property-read int|null $pre_alert_details_count
 * @property-read \App\Models\QuoteRequest|null $quote
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert query()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereManifestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert wherePreAlertCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert wherePreAlertEta($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert wherePreAlertEtd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert wherePreAlertName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert wherePreAlertNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereQuoteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereStageStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereTempInvNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlert whereVesselId($value)
 */
	class PreAlert extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\PreAlertDetail
 *
 * @property int $id
 * @property int|null $pre_alert_id
 * @property string|null $departure
 * @property string|null $departure_country
 * @property string|null $destination
 * @property string|null $destination_country
 * @property string|null $reference_no
 * @property string|null $departure_date
 * @property string|null $transit_eta
 * @property string|null $transit_ata
 * @property string|null $revised_schedule
 * @property string|null $shipment_delay_remark
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\AirportCode|null $departureAirport
 * @property-read \App\Models\AirportCode|null $destinationAirport
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereDeparture($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereDepartureCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereDepartureDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereDestination($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereDestinationCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail wherePreAlertId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereReferenceNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereRevisedSchedule($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereShipmentDelayRemark($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereTransitAta($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereTransitEta($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertDetail whereUpdatedAt($value)
 */
	class PreAlertDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\PreAlertRevision
 *
 * @property int $id
 * @property int|null $pre_alert_id
 * @property string|null $revision
 * @property string|null $comment
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision query()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision wherePreAlertId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision whereRevision($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertRevision whereUpdatedBy($value)
 */
	class PreAlertRevision extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\PreAlertVendor
 *
 * @property int $id
 * @property string|null $temp_inv_no
 * @property int|null $invoice_id
 * @property int|null $pre_alert_id
 * @property string|null $vendor_name
 * @property string|null $currency
 * @property string|null $purchase_amount
 * @property string|null $usd_amount
 * @property string|null $final_amount
 * @property string|null $vendor_po
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor query()
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereFinalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor wherePreAlertId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor wherePurchaseAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereTempInvNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereUsdAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereVendorName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PreAlertVendor whereVendorPo($value)
 */
	class PreAlertVendor extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\QuoteRequest
 *
 * @property int $id
 * @property string|null $quote_ref
 * @property string $link_ref_no
 * @property string|null $vendor_name
 * @property string|null $currency
 * @property string|null $purchase_amount
 * @property string|null $usd_amount
 * @property string|null $vendor_po
 * @property string|null $request_date
 * @property int|null $client_id
 * @property array|null $vessel_id
 * @property int|null $station_id
 * @property string|null $tariff_template_id
 * @property string|null $origin_country
 * @property string|null $origin_airport_code
 * @property string|null $destination_country
 * @property string|null $destination_airport_code
 * @property string|null $vessel_eta
 * @property string|null $vessel_etd
 * @property array|null $service_required
 * @property string|null $comment
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ContactList|null $clientName
 * @property-read \App\Models\ContactList|null $consigneeName
 * @property-read \App\Models\Currency|null $currencyName
 * @property-read \App\Models\AirportCode|null $destinationAirport
 * @property-read \App\Models\AirportCode|null $originAirport
 * @property-read \App\Models\ContactList|null $stationName
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereDestinationAirportCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereDestinationCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereLinkRefNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereOriginAirportCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereOriginCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest wherePurchaseAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereQuoteRef($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereRequestDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereServiceRequired($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereStationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereTariffTemplateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereUsdAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereVendorName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereVendorPo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereVesselEta($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereVesselEtd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequest whereVesselId($value)
 */
	class QuoteRequest extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QuoteRequestDetail
 *
 * @property int $id
 * @property int|null $quote_request_id
 * @property int|null $stock_entry_id
 * @property int|null $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\StockEntry|null $stock
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail whereQuoteRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail whereStockEntryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteRequestDetail whereUpdatedAt($value)
 */
	class QuoteRequestDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QuoteTariff
 *
 * @property int $id
 * @property int $quote_id
 * @property int|null $tariff_id
 * @property string|null $tariff_name
 * @property string|null $piece
 * @property string|null $quantity
 * @property int|null $quote_tariff_charge_id
 * @property string|null $hub_rate
 * @property string|null $hub_amount
 * @property string|null $client_rate
 * @property string|null $client_amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TariffMaster|null $tariff
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereClientAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereClientRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereHubAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereHubRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff wherePiece($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereQuoteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereQuoteTariffChargeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereTariffId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereTariffName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariff whereUpdatedAt($value)
 */
	class QuoteTariff extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QuoteTariffCharge
 *
 * @property int $id
 * @property int|null $quote_id
 * @property string|null $hub_total_kg
 * @property string|null $hub_no_of_orders
 * @property string|null $client_total_kg
 * @property string|null $client_no_of_orders
 * @property string|null $total_hub_rate
 * @property string|null $total_hub_price
 * @property string|null $total_client_rate
 * @property string|null $total_client_price
 * @property string|null $currency
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereClientNoOfOrders($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereClientTotalKg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereHubNoOfOrders($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereHubTotalKg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereQuoteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereTotalClientPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereTotalClientRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereTotalHubPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereTotalHubRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuoteTariffCharge whereUpdatedAt($value)
 */
	class QuoteTariffCharge extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Stock
 *
 * @property int $id
 * @property int|null $stock_id
 * @property int|null $quote_id
 * @property int|null $manifest_id
 * @property int|null $pre_alert_id
 * @property int|null $consignee_id
 * @property int|null $client_id
 * @property int|null $vessel_id
 * @property int|null $supplier_id
 * @property int|null $origin_station_id
 * @property int|null $destination_station_id
 * @property string|null $vessel_po
 * @property string|null $mode_of_arrival
 * @property string|null $arrival_date
 * @property string|null $transit_no
 * @property string|null $stock_status
 * @property string|null $status
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ContactList|null $client
 * @property-read \App\Models\ContactList|null $consignee
 * @property-read \App\Models\ContactList|null $destinationStation
 * @property-read \App\Models\ContactList|null $originStation
 * @property-read \App\Models\StockEntry|null $stock
 * @property-read \App\Models\ContactList|null $supplier
 * @property-read \App\Models\ContactVessel|null $vessel
 * @method static \Illuminate\Database\Eloquent\Builder|Stock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Stock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Stock query()
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereArrivalDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereConsigneeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereDestinationStationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereManifestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereModeOfArrival($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereOriginStationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock wherePreAlertId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereQuoteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereStockId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereStockStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereSupplierId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereTransitNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereVesselId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Stock whereVesselPo($value)
 */
	class Stock extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\StockCharge
 *
 * @property int $id
 * @property int|null $stock_entry_id
 * @property string|null $description
 * @property int|null $agent
 * @property string|null $invoice
 * @property string|null $charges
 * @property string|null $currency
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ContactList|null $agentName
 * @property-read \App\Models\Currency|null $currencyName
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge query()
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereCharges($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereInvoice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereStockEntryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockCharge whereUpdatedAt($value)
 */
	class StockCharge extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\StockEntry
 *
 * @property int $id
 * @property string|null $stock_entry_no
 * @property int|null $station_code
 * @property string|null $arrival_date
 * @property string|null $entry_date
 * @property string|null $vessel
 * @property string|null $client
 * @property int|null $supplier
 * @property string|null $vessel_po_no
 * @property int|null $cargo
 * @property string|null $cargo_hsn
 * @property string|null $country
 * @property string|null $transit_no
 * @property string|null $package_type
 * @property string|null $status
 * @property string|null $repacking_status
 * @property string|null $repacking_status_remarks
 * @property string|null $fumigation_status
 * @property string|null $no_of_pieces
 * @property string|null $total_weight
 * @property string|null $currency
 * @property string|null $cargo_value
 * @property string|null $cargo_charges
 * @property string|null $mode_of_arrival
 * @property string|null $pickup_status
 * @property string|null $storage_type
 * @property string|null $comments
 * @property string|null $eu_reference
 * @property string|null $t1_validity_date
 * @property string|null $exa_validity_date
 * @property int $is_approved
 * @property int $is_remainder_mail_sent
 * @property int $remainder_count
 * @property int $active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Cargo|null $cargoDesc
 * @property-read \App\Models\ContactList|null $clientName
 * @property-read \App\Models\Currency|null $currencyName
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection|\Spatie\MediaLibrary\MediaCollections\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read \App\Models\ContactList|null $stationName
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\StockCharge[] $stockCharges
 * @property-read int|null $stock_charges_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\StockEntryDetail[] $stockDetails
 * @property-read int|null $stock_details_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Stock[] $stockHistory
 * @property-read int|null $stock_history_count
 * @property-read \App\Models\ContactList|null $supplierName
 * @property-read \App\Models\ContactVessel|null $vesselName
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry query()
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereArrivalDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereCargo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereCargoCharges($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereCargoHsn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereCargoValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereClient($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereEntryDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereEuReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereExaValidityDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereFumigationStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereIsApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereIsRemainderMailSent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereModeOfArrival($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereNoOfPieces($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry wherePackageType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry wherePickupStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereRemainderCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereRepackingStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereRepackingStatusRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereStationCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereStockEntryNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereStorageType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereSupplier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereT1ValidityDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereTotalWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereTransitNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereVessel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntry whereVesselPoNo($value)
 */
	class StockEntry extends \Eloquent implements \Spatie\MediaLibrary\HasMedia {}
}

namespace App\Models{
/**
 * App\Models\StockEntryDetail
 *
 * @property int $id
 * @property int|null $stock_entry_id
 * @property string|null $length
 * @property string|null $width
 * @property string|null $height
 * @property string|null $weight
 * @property string|null $pieces
 * @property string|null $dg
 * @property string|null $medicine
 * @property string|null $package_type
 * @property string|null $repacking_status
 * @property string|null $cw_air
 * @property string|null $cw_courier
 * @property string|null $cbm
 * @property string|null $chargeable_weight
 * @property string|null $cargo_type
 * @property string|null $warehouse_location
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereCargoType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereCbm($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereChargeableWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereCwAir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereCwCourier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereDg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereHeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereLength($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereMedicine($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail wherePackageType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail wherePieces($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereRepackingStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereStockEntryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereWarehouseLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StockEntryDetail whereWidth($value)
 */
	class StockEntryDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\SubInvoice
 *
 * @property int $id
 * @property int|null $main_invoice_id
 * @property string|null $sub_invoice_no
 * @property int|null $vessel_id
 * @property string|null $shipment_no
 * @property string|null $customer_ref_no
 * @property string|null $payment_terms
 * @property string|null $invoice_date
 * @property string|null $due_date
 * @property string|null $recipient
 * @property string|null $notes
 * @property string|null $chargeable_weight
 * @property string|null $invoice_amount
 * @property string|null $invoice_currency
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\SubInvoiceDetail[] $subInvoiceDetails
 * @property-read int|null $sub_invoice_details_count
 * @property-read \App\Models\ContactVessel|null $vessel
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice query()
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereChargeableWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereCustomerRefNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereInvoiceAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereInvoiceCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereInvoiceDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereMainInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice wherePaymentTerms($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereRecipient($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereShipmentNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereSubInvoiceNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoice whereVesselId($value)
 */
	class SubInvoice extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\SubInvoiceDetail
 *
 * @property int $id
 * @property int|null $main_invoice_id
 * @property int|null $sub_invoice_id
 * @property string|null $description
 * @property string|null $currency
 * @property string|null $total_amount
 * @property int|null $quantity
 * @property string|null $unit_price
 * @property string|null $total_price
 * @property string|null $usd_net_value
 * @property string|null $gst
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\SubInvoice|null $sub_invoice
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereGst($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereMainInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereSubInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereUnitPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubInvoiceDetail whereUsdNetValue($value)
 */
	class SubInvoiceDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TariffClient
 *
 * @property int $id
 * @property int|null $client_id
 * @property int|null $station_id
 * @property int|null $tariff_template_id
 * @property int|null $tariff_id
 * @property string|null $rate
 * @property string|null $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient query()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereStationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereTariffId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereTariffTemplateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffClient whereUpdatedAt($value)
 */
	class TariffClient extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TariffHub
 *
 * @property int $id
 * @property int|null $station_id
 * @property int|null $tariff_template_id
 * @property int|null $tariff_id
 * @property string|null $rate
 * @property string|null $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TariffMaster|null $tariff
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub query()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub whereRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub whereStationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub whereTariffId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub whereTariffTemplateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffHub whereUpdatedAt($value)
 */
	class TariffHub extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TariffMaster
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $amount
 * @property string $calculation_rule
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster query()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster whereCalculationRule($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffMaster whereUpdatedAt($value)
 */
	class TariffMaster extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TariffTemplate
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $mode_of_transport
 * @property string|null $currency
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Currency|null $currencyName
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\TariffTemplateDetail[] $template_detail
 * @property-read int|null $template_detail_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\TariffMaster[] $template_details
 * @property-read int|null $template_details_count
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate query()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate whereModeOfTransport($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplate whereUpdatedAt($value)
 */
	class TariffTemplate extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TariffTemplateDetail
 *
 * @property int $id
 * @property int|null $tariff_template_id
 * @property int|null $tariff_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TariffMaster|null $tariff
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplateDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplateDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplateDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplateDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplateDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplateDetail whereTariffId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplateDetail whereTariffTemplateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TariffTemplateDetail whereUpdatedAt($value)
 */
	class TariffTemplateDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Spatie\Permission\Models\Permission[] $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Spatie\Permission\Models\Role[] $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Laravel\Sanctum\PersonalAccessToken[] $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User permission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User role($roles, $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 */
	class User extends \Eloquent implements \Filament\Models\Contracts\FilamentUser {}
}

