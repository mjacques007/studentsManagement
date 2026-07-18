<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('welcome');
});

Route::get('about', function () {
    return 'about page';
});

Route::prefix('details')->group(function () {
    Route::get('students', function () {
        return 'this is students page';
    })->name('students-Details');
    Route::get('teachers', function () {
        return 'this is teachers page';
    })->name('teachers-Details');
});

Route::get('student/{id}/{reg}', function ($id, $reg) {
    return "This student is number {$id} and his registration number is {$reg}";
});

Route::fallback(function () {
    return "page not found. You must look for an existing page please";
});
    
    