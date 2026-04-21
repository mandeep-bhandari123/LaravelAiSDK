<?php

use App\Ai\Agents\PersonalAssistant;
use App\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
  
Route::post('/chat', [AssistantController::class,'chat']);
