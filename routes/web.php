<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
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

// Route::get('/students', [UserController::class, 'index'])
//     ->name('students.index');

// Route::get('/students/{id}', [StudentsController::class, 'show'])->name('students.show');

Route::name('students.')->prefix('students')->group(function(){

    Route::get('/', [UserController::class, 'index'])->name('index');

    Route::get('/{studentsId}', [UserController::class, 'show'])->name('students.show');

});

