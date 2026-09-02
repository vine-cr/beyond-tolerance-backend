<?php

use App\Http\Controllers\CouplingController;
use Illuminate\Support\Facades\Route;

Route::get('/coupling', [CouplingController::class, 'show']);
