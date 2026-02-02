<?php // Code within app\Helpers\Helper.php

namespace App\Helpers;

use App\Enums\StageStatus;
use App\Models\AdHocQuote;
use App\Models\AirportCode;
use App\Models\Consignee;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Currency;
use App\Models\CurrencyRate;
use App\Models\Manifest;
use App\Models\ManifestDetail;
use App\Models\PreAlert;
use App\Models\QuoteRequest;
use App\Models\Stock;
use App\Models\TariffClient;
use App\Models\TariffHub;
use Config;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PragmaRX\Countries\Package\Countries;

class Helper
{
    public static function applClasses()
    {
        // Demo
        $fullURL = request()->fullurl();
        if (App()->environment() === 'production') {
            for ($i = 1; $i < 7; $i++) {
                $contains = Str::contains($fullURL, 'demo-' . $i);
                if ($contains === true) {
                    $data = config('custom.' . 'demo-' . $i);
                }
            }
        } else {
            $data = config('custom.custom');
        }

        // default data array
        $DefaultData = [
            'mainLayoutType' => 'vertical',
            'theme' => 'light',
            'sidebarCollapsed' => false,
            'navbarColor' => '',
            'horizontalMenuType' => 'floating',
            'verticalMenuNavbarType' => 'floating',
            'footerType' => 'static', //footer
            'layoutWidth' => 'boxed',
            'showMenu' => true,
            'bodyClass' => '',
            'pageClass' => '',
            'pageHeader' => true,
            'contentLayout' => 'default',
            'blankPage' => false,
            'defaultLanguage' => 'en',
            'direction' => env('MIX_CONTENT_DIRECTION', 'ltr'),
        ];

        // if any key missing of array from custom.php file it will be merge and set a default value from dataDefault array and store in data variable
        $data = array_merge($DefaultData, $data);

        // All options available in the template
        $allOptions = [
            'mainLayoutType' => array('vertical', 'horizontal'),
            'theme' => array('light' => 'light', 'dark' => 'dark-layout', 'bordered' => 'bordered-layout', 'semi-dark' => 'semi-dark-layout'),
            'sidebarCollapsed' => array(true, false),
            'showMenu' => array(true, false),
            'layoutWidth' => array('full', 'boxed'),
            'navbarColor' => array('bg-primary', 'bg-info', 'bg-warning', 'bg-success', 'bg-danger', 'bg-dark'),
            'horizontalMenuType' => array('floating' => 'navbar-floating', 'static' => 'navbar-static', 'sticky' => 'navbar-sticky'),
            'horizontalMenuClass' => array('static' => '', 'sticky' => 'fixed-top', 'floating' => 'floating-nav'),
            'verticalMenuNavbarType' => array('floating' => 'navbar-floating', 'static' => 'navbar-static', 'sticky' => 'navbar-sticky', 'hidden' => 'navbar-hidden'),
            'navbarClass' => array('floating' => 'floating-nav', 'static' => 'navbar-static-top', 'sticky' => 'fixed-top', 'hidden' => 'd-none'),
            'footerType' => array('static' => 'footer-static', 'sticky' => 'footer-fixed', 'hidden' => 'footer-hidden'),
            'pageHeader' => array(true, false),
            'contentLayout' => array('default', 'content-left-sidebar', 'content-right-sidebar', 'content-detached-left-sidebar', 'content-detached-right-sidebar'),
            'blankPage' => array(false, true),
            'sidebarPositionClass' => array('content-left-sidebar' => 'sidebar-left', 'content-right-sidebar' => 'sidebar-right', 'content-detached-left-sidebar' => 'sidebar-detached sidebar-left', 'content-detached-right-sidebar' => 'sidebar-detached sidebar-right', 'default' => 'default-sidebar-position'),
            'contentsidebarClass' => array('content-left-sidebar' => 'content-right', 'content-right-sidebar' => 'content-left', 'content-detached-left-sidebar' => 'content-detached content-right', 'content-detached-right-sidebar' => 'content-detached content-left', 'default' => 'default-sidebar'),
            'defaultLanguage' => array('en' => 'en', 'fr' => 'fr', 'de' => 'de', 'pt' => 'pt'),
            'direction' => array('ltr', 'rtl'),
        ];

        //if mainLayoutType value empty or not match with default options in custom.php config file then set a default value
        foreach ($allOptions as $key => $value) {
            if (array_key_exists($key, $DefaultData)) {
                if (gettype($DefaultData[$key]) === gettype($data[$key])) {
                    // data key should be string
                    if (is_string($data[$key])) {
                        // data key should not be empty
                        if (isset($data[$key]) && $data[$key] !== null) {
                            // data key should not be exist inside allOptions array's sub array
                            if (!array_key_exists($data[$key], $value)) {
                                // ensure that passed value should be match with any of allOptions array value
                                $result = array_search($data[$key], $value, 'strict');
                                if (empty($result) && $result !== 0) {
                                    $data[$key] = $DefaultData[$key];
                                }
                            }
                        } else {
                            // if data key not set or
                            $data[$key] = $DefaultData[$key];
                        }
                    }
                } else {
                    $data[$key] = $DefaultData[$key];
                }
            }
        }

        //layout classes
        $layoutClasses = [
            'theme' => $data['theme'],
            'layoutTheme' => $allOptions['theme'][$data['theme']],
            'sidebarCollapsed' => $data['sidebarCollapsed'],
            'showMenu' => $data['showMenu'],
            'layoutWidth' => $data['layoutWidth'],
            'verticalMenuNavbarType' => $allOptions['verticalMenuNavbarType'][$data['verticalMenuNavbarType']],
            'navbarClass' => $allOptions['navbarClass'][$data['verticalMenuNavbarType']],
            'navbarColor' => $data['navbarColor'],
            'horizontalMenuType' => $allOptions['horizontalMenuType'][$data['horizontalMenuType']],
            'horizontalMenuClass' => $allOptions['horizontalMenuClass'][$data['horizontalMenuType']],
            'footerType' => $allOptions['footerType'][$data['footerType']],
            'sidebarClass' => '',
            'bodyClass' => $data['bodyClass'],
            'pageClass' => $data['pageClass'],
            'pageHeader' => $data['pageHeader'],
            'blankPage' => $data['blankPage'],
            'blankPageClass' => '',
            'contentLayout' => $data['contentLayout'],
            'sidebarPositionClass' => $allOptions['sidebarPositionClass'][$data['contentLayout']],
            'contentsidebarClass' => $allOptions['contentsidebarClass'][$data['contentLayout']],
            'mainLayoutType' => $data['mainLayoutType'],
            'defaultLanguage' => $allOptions['defaultLanguage'][$data['defaultLanguage']],
            'direction' => $data['direction'],
        ];
        // set default language if session hasn't locale value the set default language
        if (!session()->has('locale')) {
            app()->setLocale($layoutClasses['defaultLanguage']);
        }

        // sidebar Collapsed
        if ($layoutClasses['sidebarCollapsed'] == 'true') {
            $layoutClasses['sidebarClass'] = "menu-collapsed";
        }

        // blank page class
        if ($layoutClasses['blankPage'] == 'true') {
            $layoutClasses['blankPageClass'] = "blank-page";
        }

        return $layoutClasses;
    }

    public static function updatePageConfig($pageConfigs)
    {
        $demo = 'custom';
        $fullURL = request()->fullurl();
        if (App()->environment() === 'production') {
            for ($i = 1; $i < 7; $i++) {
                $contains = Str::contains($fullURL, 'demo-' . $i);
                if ($contains === true) {
                    $demo = 'demo-' . $i;
                }
            }
        }
        if (isset($pageConfigs)) {
            if (count($pageConfigs) > 0) {
                foreach ($pageConfigs as $config => $val) {
                    Config::set('custom.' . $demo . '.' . $config, $val);
                }
            }
        }
    }

    public static function getFlag($country)
    {
        $countries = new Countries();

        $countryFlag =
            $countries->whereNameCommon($country)
                ->first()
                ->flag->flag_icon;
        return '<span class="countryFlag">' . $countryFlag . '</span>';
    }

    public static function contactListId($userId)
    {
        $contact = ContactList::whereUserId($userId)->first();
        return $contact->id ?? null;
    }

    public static function contactListDetails($id)
    {
        $contact = ContactList::find($id);
        return $contact;
    }

    public static function vesselDetail($id)
    {
        $contact = ContactVessel::find($id);
        return $contact;
    }

    public static function getConvertedValue($price, $currency): float|int
    {
        if ($currency){
            $currencyCheck = Currency::whereName($currency)->first();
            $currencyRate = CurrencyRate::whereQuoteCurrency($currencyCheck->id)->first();
            if($currencyRate) {
                $rate = (float)$currencyRate->convertion_rate ?? 1;
            }else{
                $rate = 1;
            }
        }
        else{
            $rate = 1;
        }
        return (float)$price * $rate;
    }

    public static function consigneeDetail($id)
    {
        $consignee = ContactList::find($id);
        return $consignee;
    }

    public static function airportDetail($id)
    {
        $airport = AirportCode::find($id);
        return $airport;
    }

    public static function INITIALS($employee_name)
    {
        $words = explode(" ", $employee_name);
        $initials = null;
        foreach ($words as $w) {
            $initials .= $w[0];
        }
        return $initials;
    }

    public static function getAuthPrefix()
    {
        $prefix = '';
        if (Auth::check()) {
//            $prefix = substr(Auth::user()->name, 0, 3);
            $prefix = auth()->user()->initial;
        }
        return $prefix;
    }

    public static function getQuoteNumber()
    {
        $prefix = self::getAuthPrefix();
        $year = date('y');
        $month = date('m');
        $quote_request_last_id = QuoteRequest::whereCreatedBy(auth()->user()->id)->latest()->first();
        if ($quote_request_last_id) {
            $quote_ref = $quote_request_last_id->quote_ref;
            $quote_ref_arr = explode('-', $quote_ref);
            if ($quote_ref_arr[1] == $prefix && $quote_ref_arr[3] == $year && $quote_ref_arr[4] == $month) {
                $quote_ref_arr[5] = $quote_ref_arr[5] + 1;
                $quote_no = implode('-', $quote_ref_arr);
            } else {
                $quote_no = 'FM-' . $prefix . '-Q-' . $year . '-' . $month . '-1001';
            }
        } else {
            $quote_no = 'FM-' . $prefix . '-Q-' . $year . '-' . $month . '-1001';
        }
        return $quote_no;
    }

    public static function getAdHocQuoteNumber()
    {
        $prefix = self::getAuthPrefix();
        $year = date('y');
        $month = date('m');
        $quote_request_last_id = AdHocQuote::whereCreatedBy(auth()->user()->id)->latest()->first();
        if ($quote_request_last_id) {
            $quote_ref = $quote_request_last_id->quote_ref;
            $quote_ref_arr = explode('-', $quote_ref);
            if ($quote_ref_arr[1] == $prefix && $quote_ref_arr[3] == $year && $quote_ref_arr[4] == $month) {
                $quote_ref_arr[5] = $quote_ref_arr[5] + 1;
                $quote_no = implode('-', $quote_ref_arr);
            } else {
                $quote_no = 'FM-' . $prefix . '-AQ-' . $year . '-' . $month . '-1001';
            }
        } else {
            $quote_no = 'FM-' . $prefix . '-AQ-' . $year . '-' . $month . '-1001';
        }
        return $quote_no;
    }

    public static function getTemporaryInvNumber()
    {
        $prefix = 'Fliq';
        $year = date('y');
        $month = date('m');
        $quote_request_last_id = QuoteRequest::orderByDesc('link_ref_no')->first();
        if ($quote_request_last_id) {
            $quote_ref = $quote_request_last_id->link_ref_no;
            $quote_ref_arr = explode('-', $quote_ref);
            if ($quote_ref_arr[1] == $prefix && $quote_ref_arr[3] == $year && $quote_ref_arr[4] == $month) {
                $quote_ref_arr[5] = $quote_ref_arr[5] + 1;
                $quote_no = implode('-', $quote_ref_arr);
            } else {
                $quote_no = 'FM-' . $prefix . '-INV-' . $year . '-' . $month . '-1001';
            }
        } else {
            $quote_no = 'FM-' . $prefix . '-INV-' . $year . '-' . $month . '-1001';
        }
        return $quote_no;
    }

    public static function getTemporaryInvAdHocQouteNumber()
    {
        $prefix = 'Fliq';
        $year = date('y');
        $month = date('m');
        $quote_request_last_id = AdHocQuote::latest()->first();
        if ($quote_request_last_id) {
            $quote_ref = $quote_request_last_id->link_ref_no;
            $quote_ref_arr = explode('-', $quote_ref);
            if ($quote_ref_arr[1] == $prefix && $quote_ref_arr[3] == $year && $quote_ref_arr[4] == $month) {
                $quote_ref_arr[5] = $quote_ref_arr[5] + 1;
                $quote_no = implode('-', $quote_ref_arr);
            } else {
                $quote_no = 'FM-' . $prefix . '-AINV-' . $year . '-' . $month . '-1001';
            }
        } else {
            $quote_no = 'FM-' . $prefix . '-AINV-' . $year . '-' . $month . '-1001';
        }
        return $quote_no;
    }

    public static function getManifestNumber()
    {
        $prefix = self::getAuthPrefix();
        $year = date('y');
        $month = date('m');
//        $manifest_last_id = Manifest::whereCreatedBy(auth()->user()->id)->latest()->first();
        $manifest_last_id = Manifest::latest()->first();
        if ($manifest_last_id) {
            $manifest_ref = $manifest_last_id->manifest_code;
            $manifest_ref_arr = explode('-', $manifest_ref);
            if ($prefix && $manifest_ref_arr[2] == $year && $manifest_ref_arr[3] == $month) {
//            if ($manifest_ref_arr[1] == $prefix && $manifest_ref_arr[2] == $year && $manifest_ref_arr[3] == $month) {
                $manifest_ref_arr[1] = $prefix;
                $manifest_ref_arr[4] = $manifest_ref_arr[4] + 1;
                $manifest_no = implode('-', $manifest_ref_arr);
            } else {
                $manifest_no = 'FM-' . $prefix . '-' . $year . '-' . $month . '-1001';
            }
        } else {
            $manifest_no = 'FM-' . $prefix . '-' . $year . '-' . $month . '-1001';
        }
        return $manifest_no;
    }

    public static function getPreAlertNumber()
    {
        $prefix = self::getAuthPrefix();
        $year = date('y');
        $month = date('m');
        $pre_alert_last_id = PreAlert::whereCreatedBy(auth()->user()->id)->latest()->first();
        if ($pre_alert_last_id) {
            $pre_alert_ref = $pre_alert_last_id->pre_alert_code;
            $pre_alert_ref_arr = explode('-', $pre_alert_ref);
            if ($pre_alert_ref_arr[0] == $prefix && $pre_alert_ref_arr[2] == $year && $pre_alert_ref_arr[3] == $month) {
                $pre_alert_ref_arr[4] = $pre_alert_ref_arr[4] + 1;
                $pre_alert_no = implode('-', $pre_alert_ref_arr);
            } else {
                $pre_alert_no = $prefix . '-PA-' . $year . '-' . $month . '-1001';
            }
        } else {
            $pre_alert_no = $prefix . '-PA-' . $year . '-' . $month . '-1001';
        }
        return $pre_alert_no;
    }

    public static function podStage2Validate($manifestId)
    {
        $isValidated = true;
        $pre_alertArr = [];
        $manifestDetails = ManifestDetail::whereManifestId($manifestId)->pluck('stock_entry_id')->toArray();
        foreach ($manifestDetails as $stockId){
            $stock = Stock::whereStockId($stockId)->whereNotNull('pre_alert_id')->latest()->first();
            if ($stock) {
                $pre_alert = PreAlert::find($stock->pre_alert_id);
                if($pre_alert->getMedia('stage2_pod')->isEmpty()){
                    $isValidated = false;
                    if (!in_array($pre_alert->pre_alert_code, $pre_alertArr)) {
                        $pre_alertArr[] = $pre_alert->pre_alert_code;
                    }
                }

            }
        }
        $result = [
            'isValidated' => $isValidated,
            'pre_alertArr' => implode('<br>', $pre_alertArr)
        ];
        return $result;
    }

    public static function stage2Logic($stockId)
    {
        $stock = Stock::whereStockId($stockId)->whereNotNull('pre_alert_id')->latest()->first();

        if ($stock) {
            $pre_alert = PreAlert::find($stock->pre_alert_id);
            if ($pre_alert->stage_status == StageStatus::Stage2) {
                $pre_alert->stage_status = StageStatus::Stage3;
                $pre_alert->save();
            }
        }
    }

    public static function stage2LogicReverse($stockId)
    {
        $stock = Stock::whereStockId($stockId)->whereNotNull('pre_alert_id')->latest()->first();

        if ($stock) {
            $pre_alert = PreAlert::find($stock->pre_alert_id);
            if ($pre_alert->stage_status == StageStatus::Stage3) {
                $pre_alert->stage_status = StageStatus::Stage2;
                $pre_alert->save();
            }
        }
    }

    public static function getVesselName($vessel_ids, $vessel_type = false)
    {
        $vesselName = [];
//        $vessel_ids = explode(",", $vessel_ids);
        if ($vessel_ids) {
            foreach ($vessel_ids as $vessel_id) {
                $contact_vessel = ContactVessel::find($vessel_id);
                if ($contact_vessel) {
                    if ($vessel_type) {
                        if ($contact_vessel->vessel_type == 2) {
                            $type = 'M/T';
                        } else {
                            $type = 'M/V';
                        }
                        $vesselName[] = $type . ' ' . $contact_vessel->vessel_name;
                    } else {
                        $vesselName[] = $contact_vessel->vessel_name;
                    }
                }
            }
        }
        if (isset($vesselName[0])){
            return implode(', ', $vesselName);
        } else {
            return '-';
        }
    }

    public static function getHubTariffPrice($station_id, $template_id, $tariff_id)
    {
        $tariff_hub = TariffHub::whereStationId($station_id)->whereTariffTemplateId($template_id)->whereTariffId($tariff_id)->first();
        return $tariff_hub->amount ?? 0;
    }

    public static function getHubTariffRate($station_id, $template_id, $tariff_id)
    {
        $tariff_hub = TariffHub::whereStationId($station_id)->whereTariffTemplateId($template_id)->whereTariffId($tariff_id)->first();
        return $tariff_hub->rate ?? 0;
    }


    public static function getClientTariffPrice($station_id, $template_id, $tariff_id, $client_id)
    {
        $tariff_client = TariffClient::whereStationId($station_id)->whereTariffTemplateId($template_id)->whereTariffId($tariff_id)->whereClientId($client_id)->first();
        return $tariff_client->amount ?? 0;
    }
    public static function getClientTariffRate($station_id, $template_id, $tariff_id, $client_id)
    {
        $tariff_client = TariffClient::whereStationId($station_id)->whereTariffTemplateId($template_id)->whereTariffId($tariff_id)->whereClientId($client_id)->first();
        return $tariff_client->rate ?? 0;
    }

    public static function keyAccClientIds()
    {
        $contactArr = ContactList::whereJsonContains('opp_manager_id', (string)auth()->id())->pluck('id')->toArray();
        return $contactArr;
    }


}
