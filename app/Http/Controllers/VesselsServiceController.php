<?php

namespace App\Http\Controllers;

use App\Models\ContactVessel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VesselsServiceController extends Controller
{
    public $endPoint = "https://www.marinetraffic.com";

    public function getAllVessels(Request $request)
    {
        $contactVessels = ContactVessel::where('contact_list_id',4)->get();

        $result = [];
        foreach($contactVessels as $kntact){
            if($kntact->ship_id != ''){
                $result[] = $this->getShipDetail($kntact->ship_id);
            }
        }

        return response()->json([
            'data' => $result,
        ]);
    }

    public function getShipDetail($ship_id)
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
            return response()->json([
                'message' => 'Unable to get ship information!'
            ],400);
        }

        $result = $response->object();

        if(!$result){
            return response()->json([
                'message' => 'Unable to get ship information!'
            ],400);
        }

        $rs = [];
        $rs['lat'] = $result->values->ship_lat;
        $rs['lon'] = $result->values->ship_lon;
        $rs['ship_name'] = $result->values->shipname;

        return $rs;
    }
}
