<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ProjectController;

Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
// Route::post('/import', [ProjectController::class, 'import'])->name('projects.import');
Route::post('/import', [ProjectController::class, 'import'])->name('projects.import.post');

//  halaman upload Excel
Route::get('/import', function () {
    return view('projects.import');
})->name('projects.import');

Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
Route::resource('projects', App\Http\Controllers\ProjectController::class);

Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/filter-options', [ProjectController::class, 'filterOptions'])->name('projects.filterOptions');

Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
