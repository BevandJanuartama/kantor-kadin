<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('karyawan', App\Http\Controllers\KaryawanController::class);
Route::resource('departemen', App\Http\Controllers\DepartemenController::class)
     ->parameters([
         'departemen' => 'departemen' // Ini memaksa parameter menjadi {departemen} bukan {departeman}
     ]);