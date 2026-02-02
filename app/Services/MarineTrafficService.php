<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MarineTrafficService
{
    private $endPoint = "https://www.marinetraffic.com";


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

        if($result->text){
            $res['status'] = $result->text->status_name;
            $res['image_thumb'] = $result->text->img_thumb;
            $res['img_medium'] = $result->text->img_medium;
            $res['ship_detail_url'] = $result->text->ship_detail_url;
        }
        $res['ship'] = $result->values;
        $res['speed_course'] = $result->values->speed."kn / ".$result->values->course."°";
        if($result->voyage){
            $res['voyage'] = $result->voyage;

            $date = Carbon::parse($result->voyage->departure_port_info_portTime);

            $date->utcOffset($result->voyage->departure_port_info_offset);

            $etaDate = Carbon::parse($result->voyage->arrival_time_datetime);

            $etaDate->utcOffset($result->voyage->arrival_time_offset);

            $res['atd'] = $date->toDateTimeString();
            $res['atd_text'] = 'Actual Time of Departure LT (UTC '.$date->tzName.')';
            $res['eta'] = $etaDate->toDateTimeString();
            $res['eta_text'] = 'Estimated Time of Arrival LT (UTC '.$etaDate->tzName.')';
        }

        return response()->json([
            'data' => $res,
            'message' => 'Ship details fetched!'
        ],200);
    }

    public function lookupVessel($term)
    {
        $response = Http::withHeaders([
            'Cache-Control' => 'no-cache',
            'Vessel-Image' => '00a9f0706fec2c78894adaa3be4ee154f616',
            'referer' => $this->endPoint.'en/ais/home/shipid:722193/zoom:9',
            'cookie' => "CAKEPHP=".Str::random(30)
        ])->get($this->endPoint.'/map/searchjson',[
            'term' => $term
        ]);
        // dd($response->body());

        if($response->status() != 200){
            return response()->json([
                'message' => 'Unable to get vessel information!'
            ],400);
        }

        $result = $response->object();

        return response()->json([
            'message' => 'Unable to get vessel information!'
        ],400);
    }

    public function getPortInfo($filter)
    {
        $response = Http::withHeaders([
            'Cache-Control' => 'no-cache',
            'Vessel-Image' => '00a9f0706fec2c78894adaa3be4ee154f616'
        ])->get($this->endPoint.'/en/reports',[
            'asset_type' => 'ports',
            'columns' => "flag,portname,unlocode,photo,vessels_in_port,vessels_departures,vessels_arrivals,vessels_expected_arrivals,local_time,anchorage,geographical_area_one,geographical_area_two,coverage"
        ]);
        // dd($response->body());

        if($response->status() != 200){
            return response()->json([
                'message' => 'Unable to get ports information!'
            ],400);
        }

        $result = $response->object();

        if(!$result){
            return response()->json([
                'message' => 'Unable to get ports information!'
            ],400);
        }

        $collection = collect($result->data)->whereIn('COUNTRY_CODE',$filter)->values()->toArray();

        return  response()->json([
            'data' => $collection,
            'message' => 'Port details fetched!'
        ],200);

    }
}
