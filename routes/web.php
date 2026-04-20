<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AntrianController;

Route::get('/', function () {
    return view('antrian');
});

Route::get('/download-antrian/{id}', [AntrianController::class, 'downloadPdf'])->name('download.pdf');
