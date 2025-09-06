<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NarutoController;

Route::get('/',function(){return response()->json(['Sucesso'=>true]);});
Route::get('/naruto', [NarutoController::class, 'index']);       
Route::get('/naruto/{naruto}', [NarutoController::class, 'show']); 
Route::post('/naruto', [NarutoController::class, 'store']);    
Route::put('/naruto/{naruto}', [NarutoController::class, 'update']); 
Route::delete('/naruto/{naruto}', [NarutoController::class, 'destroy']); 