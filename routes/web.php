<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FormationController;


Route::get('/formations', [FormationController::class, 'index']);
Route::get('/formations/create', [FormationController::class, 'create']);
Route::post('/formations', [FormationController::class, 'store']);
Route::get('/formations/{id}/edit', [FormationController::class, 'edit']);
Route::put('/formations/{id}', [FormationController::class, 'update']);
Route::delete('/formations/{id}', [FormationController::class, 'destroy']);

Route::get('/lang/{lang}', function ($lang) {
    session()->put('lang', $lang);
    return redirect('/formations');

    return back();
});