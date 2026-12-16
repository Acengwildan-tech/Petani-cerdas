<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IoTController;

Route::post('/iot/sync', [IoTController::class, 'sync']);