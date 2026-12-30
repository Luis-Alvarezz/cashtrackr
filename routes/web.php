<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route; // * 'Facades' - Funciones internas de Laravel para definir rutas

Route::get('/', function () { // * Méodo estático 'get' para definir una ruta de tipo GET, recibe dos parámetros: la ruta y la función anónima o callback que se ejecutará al acceder a esa ruta
    return view('welcome');
});

// ! Autenticación de usuarios, sintexis CLOUSURE:
// Route::get('/auth/register', function () {
//    return view('auth.register');
// })->name('register');

Route::get('/auth/register', [RegisterController::class, 'index'])->name('register');
Route::post('/auth/register', [RegisterController::class, 'store'])->name('register.store'); // * Concencion de 'name' que indica Laravel, 'controlador.metodo' en este caso, crear cuenta de usuario

Route::get('/auth/login', [LoginController::class, 'index'])->name('login');

Route::get('/email/verify/{id}/{hash}', function() { // * Closure method

})->name('verification.verify');