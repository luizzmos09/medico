<?php

use App\Http\Controllers\MedicoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/medico', [MedicoController::class, 'store']);

Route::get('/medico', [MedicoController::class, 'index']);