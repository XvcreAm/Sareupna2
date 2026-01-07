<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CallbackController;

// Route callback Midtrans
Route::post('/midtrans/callback', [CallbackController::class, 'handle']);
