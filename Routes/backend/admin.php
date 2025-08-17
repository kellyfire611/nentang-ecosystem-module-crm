<?php

use Illuminate\Support\Facades\Route;
use Modules\Crm\Http\Controllers\Backend\DashboardController;

/*
 * Backend Controllers
 * All route names are prefixed with 'admin.crm.'.
 */

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('react/',   [DashboardController::class, 'react'])->name('dashboard.react');
Route::get('react/{any}',   [DashboardController::class, 'react'])
  ->where('any', '.*');