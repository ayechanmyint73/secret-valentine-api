<?php

use App\Http\Controllers\ValentineCardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view ('home');
});

Route::get('/create', [
    ValentineCardController::class, 'create'
]);

Route::post('/store', [
    ValentineCardController::class, 'store'
]);

Route::get('/redeem', function () {
    return view('redeem');
});

Route::post('/redeem', [ValentineCardController::class, 'redeem']);

Route::get('/card/{code}', [ValentineCardController::class, 'show']);


