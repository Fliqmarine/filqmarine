<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\ContactVessel;
use App\Models\Stock;
use Illuminate\Support\Facades\Http;
use Webbingbrasil\FilamentMaps\Marker;

class CommonController extends Controller
{

    public $endPoint = "https://www.marinetraffic.com";
    public function getVesselsList()
    {
        $contactVessels = ContactVessel::where('contact_list_id',Helper::contactListId(auth()->guard('api')->id()))->get();
//        dd($contactVessels);
        $result = [];
        foreach($contactVessels as $kntact){
            if($kntact->ship_id != ''){
                $result[] = $this->getShipDetail($kntact->ship_id, $kntact->id);
            }
        }

        return $this->sendResponse($result,'All vessels fetched');
    }

    public function getShipDetail($ship_id, $vessel_id)
    {
        $response = Http::withHeaders([
            'Cache-Control' => 'no-cache',
            'Vessel-Image' => '00a9f0706fec2c78894adaa3be4ee154f616'
        ])->get($this->endPoint.'/en/ais/get_info_window_json',[
            'asset_type' => 'ship',
            'id' => $ship_id
        ]);
        // dd($response->body());

        if($response->status() != 200){
            return [];
        }

        $result = $response->object();

        if(!$result){
            return [];
        }

        $rs = [];
        $rs['lat'] = $result->values->ship_lat;
        $rs['lon'] = $result->values->ship_lon;
        $rs['ship_name'] = $result->values->shipname;
        $rs['stock_count'] =  Stock::whereVesselId($vessel_id)->whereIn('stock_status',['Stock','In Process'])->count();

        return $rs;
    }
}
