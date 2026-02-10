<?php

use App\Http\Controllers\CertificateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('create-certificate', [CertificateController::class, 'store']);
Route::get('check-certificate', [CertificateController::class, 'check']);
