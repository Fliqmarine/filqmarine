<?php

namespace App\Filament\Widgets;

use App\Helpers\Helper;
use App\Models\ContactVessel;
use Carbon\Carbon;
use Filament\Widgets\Widget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Http;
use Webbingbrasil\FilamentMaps\Marker;

class VesselMap extends \Webbingbrasil\FilamentMaps\Widgets\MapWidget
{
    protected static string $view = 'filament.widgets.vessel-map';

    public $endPoint = "https://www.marinetraffic.com";

    public $contactVessel, $vesselDetail = [];

    public $mapPick = [];

    protected int | string | array $columnSpan = 2;


    protected static ?int $sort = 3;

//    public function getMarkers(): array
//    {
//        return [
//            Marker::make('id')
//                ->lat(13.0827)
//                ->lng( 80.2707)
//                ->popup('Titanic')
//                ->tooltip('Republic of China'),
//
//        ];
//    }

    public function mount()
    {
        $url = url()->current();
        $expStr = explode("vessel/",$url);
        $slugs = str_replace("vessel/","",$expStr[1]);
        $contactVessels = ContactVessel::whereSlug($slugs)->get();
        $this->contactVessel = ContactVessel::whereSlug($slugs)->first();
        $result = [];
        foreach($contactVessels as $kntact){
            if($kntact->ship_id != ''){
                $result[] = $this->getShipDetail($kntact->ship_id);
            }
        }
        $arr = $result;
        foreach($arr  as $array) {
            $this->mapPick[] = Marker::make($array["ship_name"])->lat($array["lat"])->lng($array["lon"])->popup($array["ship_name"]);
        }
        $this
            ->mapMarkers($this->mapPick);
        if($this->contactVessel and $this->contactVessel->ship_id){
            $this->vesselDetail[] = $this->getVesselDetail($this->contactVessel->ship_id);
        }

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

    public function getVesselDetail($ship_id)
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

            $date->utcOffset();

            $etaDate = Carbon::parse($result->voyage->arrival_time_datetime);

            $etaDate->utcOffset();

            $res['atd'] = $date->toDateTimeString();
            $res['atd_text'] = 'Actual Time of Departure LT (UTC '.$date->tzName.')';
            $res['eta'] = $etaDate->toDateTimeString();
            $res['eta_text'] = 'Estimated Time of Arrival LT (UTC '.$etaDate->tzName.')';
        }

        return $res;
    }
}
