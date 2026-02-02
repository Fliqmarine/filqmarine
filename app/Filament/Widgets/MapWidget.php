<?php

namespace App\Filament\Widgets;

use App\Enums\StockEntryStatus;
use App\Enums\StockStatus;
use App\Enums\UserRole;
use App\Helpers\Helper;
use App\Models\ContactList;
use App\Models\ContactVessel;
use App\Models\Manifest;
use App\Models\PreAlert;
use App\Models\Stock;
use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Widgets\StatsOverviewWidget\Card;
use Filament\Widgets\Widget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Webbingbrasil\FilamentMaps\Actions;
use Webbingbrasil\FilamentMaps\Marker;

class MapWidget extends \Webbingbrasil\FilamentMaps\Widgets\MapWidget implements HasTable
{
    use InteractsWithTable;

    protected static string $view = 'filament.widgets.map-widget';

    public $endPoint = "https://www.marinetraffic.com";

    public $vessels, $contact_vessel, $contactVessel, $vesselDetail = [], $vessel_image, $active_stocks, $client_id, $client;

    public $active_manifest = [], $delivered_shipment = [];
    public $mapPick = [];

    protected int|string|array $columnSpan = 2;


    protected static ?int $sort = 3;

//    public function getMarkers(): array
//    {
//        $contactVessels = ContactVessel::where('contact_list_id', Helper::contactListId(auth()->id()))->orderBy('vessel_name')->get();
//        return [];
//    }

    public function mount()
    {
        $this->configure();

    }

    public function showAllVessel()
    {
        $contactVessels = ContactVessel::where('contact_list_id', Helper::contactListId(auth()->id()))->orderBy('vessel_name')->get();
        foreach ($contactVessels as $contactVessel) {
            $result = null;
            if ($contactVessel && $contactVessel->ship_id != '') {
                $result = $this->getShipDetail($contactVessel->ship_id);
//                dd($contactVessel->ship_id, $contactVessel);
            }
            $array = $result;

            if ($array) {
                if (array_key_exists('lat', (array)$array)) {
                    $this->addMarker(Marker::make($array["ship_name"])->lat(floatval($array["lat"]))->lng(floatval($array["lon"]))->popup($array["ship_name"]));
                }
            }
        }
    }

    public function getVesselDetail($ship_id)
    {
        $response = Http::withHeaders([
            'Cache-Control' => 'no-cache',
            'Vessel-Image' => '00a9f0706fec2c78894adaa3be4ee154f616'
        ])->get($this->endPoint . '/en/ais/get_info_window_json', [
            'asset_type' => 'ship',
            'id' => $ship_id
        ]);
        // dd($response->body());

        if ($response->status() != 200) {
            return response()->json([
                'message' => 'Unable to get ship information!'
            ], 400);
        }

        $result = $response->object();

        if (!$result) {
            return response()->json([
                'message' => 'Unable to get ship information!'
            ], 400);
        }

        if ($result->text) {
            $res['status'] = $result->text->status_name;
            $res['image_thumb'] = $result->text->img_thumb;
            $res['img_medium'] = $result->text->img_medium;
            $res['ship_detail_url'] = $result->text->ship_detail_url;
        }
        $res['ship'] = $result->values;
        $res['speed_course'] = $result->values->speed . "kn / " . $result->values->course . "°";
        if ($result->voyage) {
            $res['voyage'] = $result->voyage;

            $date = (is_numeric($result->voyage->departure_port_info_portTime)) ? Carbon::parse($result->voyage->departure_port_info_portTime) : '';
            $res['atd'] = '';
            $res['atd_text'] = '';
            if($date) {
                $date->utcOffset();
                $res['atd'] = $date->toDateTimeString();
                $res['atd_text'] = 'Actual Time of Departure LT (UTC ' . $date->tzName . ')';
            }


            $etaDate = (is_numeric($result->voyage->arrival_time_datetime)) ? Carbon::parse($result->voyage->arrival_time_datetime) : '';
            $res['eta'] = '';
            $res['eta_text'] = '';
            if($etaDate) {
                $etaDate->utcOffset();
                $res['eta'] = $etaDate->toDateTimeString();
                $res['eta_text'] = 'Estimated Time of Arrival LT (UTC ' . $etaDate->tzName . ')';
            }
        }

        return $res;
    }

    public function getShipDetail($ship_id)
    {
        $response = Http::withHeaders([
            'Cache-Control' => 'no-cache',
            'Vessel-Image' => '00a9f0706fec2c78894adaa3be4ee154f616'
        ])->get($this->endPoint . '/en/ais/get_info_window_json', [
            'asset_type' => 'ship',
            'id' => $ship_id
        ]);
//         dd($response->body());

        if ($response->status() != 200) {
            return response()->json([
                'message' => 'Unable to get ship information!'
            ], 400);
        }

        $result = $response->object();
//        dd($result);

        if (!$result) {
            return response()->json([
                'message' => 'Unable to get ship information!'
            ], 400);
        }

        $rs = [];
        $rs['lat'] = $result->values->ship_lat;
        $rs['lon'] = $result->values->ship_lon;
        $rs['ship_name'] = $result->values->shipname;
//        dd($rs);
        return $rs;

    }

    public function updated($value)
    {
//        dd($value);
        $this->markers = [];
//        if ($this->mapPick) {
//            $this->removeMarker($this->mapPick["ship_name"]);
//        }
        $this->client_id = Helper::contactListId(auth()->id());
        if ($this->client_id) {
            $this->client = ContactList::find($this->client_id);
        }
        if ($value === 'contact_vessel') {
            $this->contactVessel = ContactVessel::find($this->contact_vessel);
            $result = null;

            if ($this->contactVessel && $this->contactVessel->ship_id != '') {
                $result = $this->getShipDetail($this->contactVessel->ship_id);
            }

            $this->active_stocks = Stock::whereClientId($this->client_id)->whereVesselId($this->contact_vessel)->whereNull('manifest_id')->whereIn('stock_status', [StockEntryStatus::LANDEDGOODS, StockEntryStatus::TRANSIT, StockEntryStatus::ONSTOCK])->get();

            $activeManifestIds = Stock::whereClientId($this->client_id)->whereVesselId($this->contact_vessel)->whereNull('pre_alert_id')->pluck('manifest_id')->toArray();

            if (count($activeManifestIds) > 0) {
                $this->active_manifest = Manifest::whereIn('id', $activeManifestIds)->get();
            }

            $deliveredShipmentIds = Stock::whereClientId($this->client_id)->whereVesselId($this->contact_vessel)->whereNotNull('pre_alert_id')->pluck('pre_alert_id')->toArray();

            if (count($deliveredShipmentIds) > 0) {
                $this->delivered_shipment = PreAlert::whereIn('id', $deliveredShipmentIds)->get();
            }

            $array = $result;
//            $this->mapPick = $result;
//        if(array_key_exists('lat',(array)$arr[0])) {
            if (array_key_exists('lat', (array)$array)) {
//            foreach ($arr as $array) {
                if ($array) {
//                    $vesselid = ContactVessel::whereVesselName($array["ship_name"])->first()->id;
//                    $this->removeMarker($array["ship_name"]);
                    $this->addMarker(Marker::make($array["ship_name"])->lat(floatval($array["lat"]))->lng(floatval($array["lon"]))->popup($array["ship_name"]));
//                    $this->mapPick[] = Marker::make($array["ship_name"])->lat(floatval($array["lat"]))->lng(floatval($array["lon"]))->popup($array["ship_name"]);
                }
            }
//            }
//            $this->mapPick = $arr;
//        }else{
//            $this->mapPick = [];
//        }
//        $this->mapPick = $arr;
////        dd($this->mapPick);
//        $this
//            ->addMarker($this->mapPick[0]);
        }
        $this->vesselDetail = [];
        if ($this->contactVessel and $this->contactVessel->ship_id) {
            $this->vesselDetail[] = $this->getVesselDetail($this->contactVessel->ship_id);
            $this->vessel_image = array_key_exists('image_thumb', (array)$this->getVesselDetail($this->contactVessel->ship_id)) ? $this->getVesselDetail($this->contactVessel->ship_id)['image_thumb'] : '';
        }
//        dd($this->contactVessel, $this->vesselDetail, $this->vessel_image, $this->vesselDetail[0]);
    }

    protected string $height = '800px';

    public function getActions(): array
    {
        return [
            Actions\ZoomAction::make()->zoom(2)->disabled(),
            Actions\CenterMapAction::make()->zoom(3),

        ];
    }

    public function getFormModel(): Model|string|null
    {
        return ContactVessel::class;
    }

    public function getFormSchema(): array
    {
        if (Auth::user()->hasRole('Client User')) {
            $contactVessels = ContactVessel::whereIn('id', Auth::user()->client_vessel_id)->orderBy('vessel_name')->get();
            $this->vessels = $contactVessels;
        } else {
            $activeVessels = Stock::whereClientId(Helper::contactListId(auth()->id()))->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->groupBy('vessel_id')->pluck('vessel_id')->toArray();
            $contactVessels = ContactVessel::where('contact_list_id', Helper::contactListId(auth()->id()))->whereIn('id', $activeVessels)->orderBy('vessel_name')->get();
            $this->vessels = $contactVessels;
        }
        return [
            Select::make('contact_vessel')->label('')->options($this->vessels->pluck('vessel_name', 'id')->toArray())->reactive()->searchable()->getSearchResultsUsing(function (string $search) {

                $activeVessels = Stock::whereClientId(Helper::contactListId(auth()->id()))->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->groupBy('vessel_id')->pluck('vessel_id')->toArray();
                $vessels = ContactVessel::whereIn('id', $activeVessels)->pluck('vessel_name', 'id')->toArray();

                if ($search) {

                    $activeVessels = Stock::whereClientId(Helper::contactListId(auth()->id()))->whereNotIn('stock_status', [StockStatus::Completed, StockStatus::Finished])->groupBy('vessel_id')->pluck('vessel_id')->toArray();
                    $vessels = ContactVessel::whereIn('id', $activeVessels)->where('vessel_name', 'like', "%{$search}%")->get()->pluck('vessel_name', 'id')->toArray();
                }
                return $vessels;
            })
        ];
    }

    public function getMapOptions(): array
    {
        return ['center' => [0, 0], 'zoom' => 2,
            'maxZoom' => 18,
            'minZoom' => 2,
            'maxBounds' => [[-90, -180], [90, 180]],];
    }

}

