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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    // Logique de la page de connexion
});

Route::get('/home', function () {
    // Logique de la page de connexion
});
Route::post('/register', [App\Http\Controllers\auth\AuthController::class, 'register']);
