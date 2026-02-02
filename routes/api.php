<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommonController;
use App\Http\Controllers\Api\SapController;
use App\Http\Controllers\Api\VesselController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\QuoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//,'middleware' => ['app.request']
//Route::group(['prefix' => 'v1'], function (){
//    Route::post('login',[AuthController::class,'doLogin']);
//
//    Route::group(['middleware' => 'auth:api'], function (){
//        Route::get('user',[AuthController::class,'userInfo'])->name('api.user.info');
//        Route::get('vessels/list',[CommonController::class,'getVesselsList'])->name('api.vessels.list');
//        Route::get('vessels',[VesselController::class,'index'])->name('api.vessels.index');
//        Route::get('vessel-list',[VesselController::class,'vesselList'])->name('api.vessels.list');
//        Route::get('stocks',[StockController::class,'index'])->name('api.stocks.index');
//        Route::get('jobs',[StockController::class,'jobs'])->name('api.stocks.jobs');
//        Route::get('quotes',[QuoteController::class,'index'])->name('api.quotes.index');
//        Route::get('invoices',[StockController::class,'invoice'])->name('api.stocks.invoices');
//    });
//});
Route::group(['middleware' => 'api.sap'], function (){
    Route::post('/sap/ge-stocks',[SapController::class,'getGeStocks']);
});
