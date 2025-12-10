<?php

use App\Http\Controllers\announcementsController;
use App\Http\Controllers\HomeController;
use App\Models\announcements;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, "index"]);

Route::get('/announcements', [announcementsController::class, "index"]);
Route::get('/announcements/create', [announcementsController::class, "create"]);
Route::post('/announcements', [announcementsController::class, "store"]);

Route::get('/announcements/{id}/edit', [announcementsController::class, "edit"]);
Route::put('/announcements/{id}', [announcementsController::class, "update"]);
Route::delete('/announcements/{id}', [announcementsController::class, "destroy"]);
