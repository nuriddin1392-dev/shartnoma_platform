<?php

use App\Http\Controllers\ContractController; // Buni faylning yuqorisiga qo'shing
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Bu Laravelning standart API marshruti
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// BU BIZNING YANGI MANZILIMIZ:
Route::post('/submit-contract', [ContractController::class, 'store']);