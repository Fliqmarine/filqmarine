<?php

namespace App\Providers;

use App\Http\Livewire\Manifest\ManifestCreate;
use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
//        Filament::serving(function () {
////            if (auth()->user() and auth()->user()->can('create_stock')){
////                Filament::registerNavigationItems([
////                    NavigationItem::make('Create')
////                        ->url(StockResource::getUrl('create'))
////                        ->icon('heroicon-o-plus-circle')
////                        ->group('Stocks')
//////                    ->isActiveWhen(fn (): bool => request()->routeIs('create'))
////                        ->sort(0),
////                ]);
////            }
//
//
//
//        });

//        Filament::registerRenderHook(
//            'body.end',
//            fn (): string => Blade::render('@livewire(\'livewire-ui-modal\')'),
//        );
//

        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn (): string => Blade::render('@livewire(\'wire-elements-modal\')'),
        );

        Filament::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn (): string => Blade::render('@livewire(\'livewire-ui-slideover\')'),
        );

        FilamentAsset::register([
            Css::make('custom-stylesheet', public_path('css/custom.css')),
        ]);

//        Filament::register([
//            Js::make('custom', public_path('js/custom.js')),
//        ]);

        FilamentAsset::register([
            Js::make('jquery', asset('js/jquery-3.6.3.min.js')),
            Js::make('custom-jquery', asset('js/custom.js')),
            Js::make('leafleat', "https://unpkg.com/leaflet@1.9.2/dist/leaflet.js"),
        ]);
//
//        Filament::registerScripts([
//            asset('js/jquery-3.6.3.min.js'),
//            asset('js/custom.js'),
//        ]);
    }
}
