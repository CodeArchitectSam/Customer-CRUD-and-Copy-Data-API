<?php

use App\Http\Controllers\Api\CustomerCopyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/copy-data', [CustomerCopyController::class, 'copy']);
});
