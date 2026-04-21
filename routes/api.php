<?php

use App\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Route;

Route::post('/chat', [AssistantController::class, 'chat']);
