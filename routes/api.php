<?php

use App\Http\Controllers\Api\V1\LogController;
use Illuminate\Support\Facades\Route;

Route::post('/log', [LogController::class, 'store']);
