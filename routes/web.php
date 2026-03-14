<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
     session()->forget(['name', 'phone', 'address', 'email', 'maritalstatus']);//Borra la cache que queda
    return view('inicio');
})->name('inicio');

Route::post('/', function () {
    // Valida los datos antes de almacenar
    $validated = request()->validate([
        'name' => 'required',
        'phone' => 'required',
        'address' => 'required',
        'email' => 'required',
        'maritalstatus' => 'required',
    ]);

    // Almacena solo si pasan validación
    session($validated);

    return redirect('/landing');
})->name('inicio');

Route::get('/landing', function () {
    return view('landing');
})->name('landing');