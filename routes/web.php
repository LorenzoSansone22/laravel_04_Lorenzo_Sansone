<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MovieController;


Route::get('/', [MovieController::class, 'home'])->name('homepage');


Route::get('/film', [MovieController::class, 'index'])->name('movies.index');


Route::get('/film/dettaglio/{id}', [MovieController::class, 'show'])->name('movies.show');