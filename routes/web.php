<?php

use Illuminate\Support\Facades\Route;
use Ndtpro\NjScreenshot\Http\Controllers\CallbackController;

Route::post('/nj-screenshot/callback', CallbackController::class)->name('nj-screenshot.callback');
