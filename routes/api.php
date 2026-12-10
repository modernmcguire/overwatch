<?php

use Illuminate\Support\Facades\Route;
use ModernMcGuire\Overwatch\Http\Controllers\OverwatchController;

Route::post('/overwatch', OverwatchController::class)->name('overwatch');
