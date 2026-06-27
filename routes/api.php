<?php

use App\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::get('/mascotas', [PetController::class, 'apiIndex']);