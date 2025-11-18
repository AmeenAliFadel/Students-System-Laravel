<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentCardController;

Route::get('/', function () {
    return redirect()->route('students.index');
});

// Resource routes for students
Route::resource('students', StudentController::class);

// Card routes tied to a student (one-to-one)
Route::get('students/{student}/card/create', [StudentCardController::class, 'create'])->name('students.card.create');
Route::post('students/{student}/card', [StudentCardController::class, 'store'])->name('students.card.store');

Route::get('students/{student}/card/edit', [StudentCardController::class, 'edit'])->name('students.card.edit');
Route::put('students/{student}/card', [StudentCardController::class, 'update'])->name('students.card.update');

Route::delete('students/{student}/card', [StudentCardController::class, 'destroy'])->name('students.card.destroy');
