<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardControls;

Route::get('/', [DashboardControls::class, 'main'])->name('main');
