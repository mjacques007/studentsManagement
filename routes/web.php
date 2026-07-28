<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentsController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('welcome');
});

//Route::get('about-us', function () {
   // $name = "James Afumba Maitre";
   // $email = "jamesalimasi@gmail.com";
    //First Method 
    // return view('aboutus')->with('name', $name)->with('email', $email);
    //second way
    //return view('aboutus',compact('name', 'email') );
    //Third
   // return view('aboutus', ['name'=>$name, 'email'=>$email]);
//});

Route::view('about-us', 'aboutus');
//Route::view('contact-us', 'contactus');
Route::view('contact-us/{name}/{id}', 'contactus');

Route::view('contact-us', 'contactus')->name('contact-us');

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

Route::get('students', [StudentsController::class, 'index']);