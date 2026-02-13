<?php

use App\Http\Controllers\Api\ValentineCardController;
use Illuminate\Support\Facades\Route;

Route::post('/cards',[
    ValentineCardController::class, 'store'
]);

Route::get('/cards/{code}', [
    ValentineCardController::class, 'show'
]);
