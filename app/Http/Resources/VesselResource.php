<?php

namespace App\Http\Resources;

use App\Enums\StockStatus;
use App\Helpers\Helper;
use App\Models\Stock;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Http;

/** @mixin \App\Models\ContactVessel */
class VesselResource extends JsonResource
{

    public $endPoint = "https://www.marinetraffic.com";

    /**
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $ship_detail = $this->getVesselDetail($this->ship_id);
        $stocks = Stock::whereClientId(Helper::contactListId(auth()->id()))
            ->whereVesselId($this->id)
            ->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])
            ->orderByDesc('stock_id')->with(['stock'])->get();

        return [
            'id' => (string)$this->id,
            'vessel_code' => (string)$this->vessel_code,
            'vessel_name' => (string)$this->vessel_name,
            'slug' => (string)$this->slug,
            'email' => (string)$this->email,
            'telephone' => (string)$this->telephone,
            'imo_no' => (string)$this->imo_no,
            'ship_id' => (string)$this->ship_id,
            'ship_label' => (string)$this->ship_label,
            'ship_desc' => (string)$this->ship_desc,
            'vessel_flag' => (string)$this->vessel_flag,
            'vessel_type' => $this->vessel_type == 1 ? 'M/V' : 'M/T',
            'built_year' => (string)$this->built_year,
            'budget' => (string)number_format($this->budget,2),
            'frequency' => (string)$this->frequency,
            'client_pic_name' => (string)$this->client_pic_name,
            'client_pic_email' => (string)$this->client_pic_email,
            'client_pic_telephone' => (string)$this->client_pic_telephone,
            'supt_name' => (string)$this->supt_name,
            'supt_email' => (string)$this->supt_email,
            'supt_telephone' => (string)$this->supt_telephone,
            'renamed_vessel_name' => (string)$this->renamed_vessel_name,
            'billing_address' => (string)$this->billing_address,
            'active' => (string)$this->active,
            'created_by' => (string)$this->created_by,
            'updated_by' => (string)$this->updated_by,
            'created_at' => (string)$this->created_at,
            'updated_at' => (string)$this->updated_at,
            'vessel_detail' => (string)$this->vessel_detail,
            'media_count' => (string)$this->media_count,
            'currency' => (string)$this->currency->name,
            'vessel_image' => (string)$ship_detail['image_thumb'].'600',
            'ship_type' => (string)$ship_detail['ship']->type_name,
            'departure_port_info_country_code' => (string)$ship_detail['voyage']->departure_port_info_country_code,
            'departure_port_info_port_code' => (string)$ship_detail['voyage']->departure_port_info_port_code,
            'arrival_port_info_country_code' => (string)$ship_detail['voyage']->arrival_port_info_country_code,
            'arrival_port_info_port_code' => (string)$ship_detail['voyage']->arrival_port_info_port_code,
            'vessel_atd' => (string)$ship_detail['atd'],
            'vessel_eta' => (string)$ship_detail['eta'],
            'triangle_pos' => (string)($ship_detail['voyage']->triangle_pos / 100),
            'vessel_status' => (string)$ship_detail['status'],
            'speed_course' => (string)$ship_detail['speed_course'],
            'reported_draught' => (string)$ship_detail['ship']->reported_draught,
            'ship_lat' => (string)$ship_detail['ship']->ship_lat,
            'ship_lon' => (string)$ship_detail['ship']->ship_lon,
            'stocks' => []
//            'stocks' => $stocks ? StockResource::collection($stocks) : null
        ];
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
//        dd($result);

        if($result->text){
            $res['status'] = $result->text->status_name ?? '';
            $res['image_thumb'] = $result->text->img_thumb ?? '';
            $res['img_medium'] = $result->text->img_medium ?? '';
            $res['ship_detail_url'] = $result->text->ship_detail_url ?? '';
        }
        $res['ship'] = $result->values;
        $res['speed_course'] = $result->values->speed."kn / ".$result->values->course."°";
        if($result->voyage){
            $res['voyage'] = $result->voyage;
            $res['atd'] = 'NA';
            $res['eta'] = 'NA';
            if ($result->voyage->departure_port_info_portTime != ' - ') {
                $date = Carbon::parse($result->voyage->departure_port_info_portTime);
                $date->utcOffset();
                $res['atd'] = $date->toDateTimeString();
                $res['atd_text'] = 'Actual Time of Departure LT (UTC '.$date->tzName.')';
            }

            if ($result->voyage->arrival_time_datetime != ' - ') {
                $etaDate = Carbon::parse($result->voyage->arrival_time_datetime);
                $etaDate->utcOffset();
                $res['eta'] = $etaDate->toDateTimeString();
                $res['eta_text'] = 'Estimated Time of Arrival LT (UTC '.$etaDate->tzName.')';
            }

        }

        return $res;
    }
}
