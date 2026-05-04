<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MountainController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;

// Mountains
Route::get('/mountains', [MountainController::class, 'index']);
Route::get('/mountains/{id}', [MountainController::class, 'show']);
Route::post('/mountains', [MountainController::class, 'store']);

// Routes
Route::get('/routes', [RouteController::class, 'index']);
Route::get('/routes/{id}', [RouteController::class, 'show']);
Route::post('/routes', [RouteController::class, 'store']);

// Schedules
Route::get('/schedules', [ScheduleController::class, 'index']);
Route::get('/schedules/{id}', [ScheduleController::class, 'show']);
Route::post('/schedules', [ScheduleController::class, 'store']);
Route::post('/schedules/{id}/reduce-quota', [ScheduleController::class, 'reduceQuota']);
Route::post('/schedules/{id}/restore-quota', [ScheduleController::class, 'restoreQuota']);
Route::get('/schedules/check', [ScheduleController::class, 'checkAvailability']);