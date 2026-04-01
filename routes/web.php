<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');

    });*/
    use App\Http\Controllers\OperacionesController;

    Route::get('operacionesSumar/{num1}/{num2}',[OperacionesController::class,'sumar']);
    Route::get('operacionesMultiplicar/{num1}/{num2}',[OperacionesController::class,'multiplicar']);
    Route::get('operacion/{num1}/{num2}/{num3}',[OperacionesController::class,'cuadratica']);