<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AntrianController;

Route::post("/pesan-antrian", [AntrianController::class, 'store']);