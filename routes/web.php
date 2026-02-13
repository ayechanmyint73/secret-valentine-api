<?php

use App\Http\Controllers\Api\ValentineCardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view ('home');
});

Route::get('/create', [
    ValentineCardController::class, 'create'
]);

Route::get('/store', [
    ValentineCardController::class, 'store'
]);


