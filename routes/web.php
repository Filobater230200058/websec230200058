<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Mini Test
Route::get('/minitest', function () {
    $bill = [
        ['item' => 'Milk', 'qty' => 2, 'price' => 25],
        ['item' => 'Bread', 'qty' => 1, 'price' => 10],
        ['item' => 'Butter', 'qty' => 1, 'price' => 15],
    ];
    return view('minitest', compact('bill'));
});

// Transcript
Route::get('/transcript', function () {
    $student = [
        'name' => 'Filobater Lotfy',
        'id' => '230200058',
        'department' => 'Computer Science',
        'semester' => 'Fall 2025',
    ];

    $courses = [
        ['code' => 'CS101', 'title' => 'Introduction to Programming', 'grade' => 'A', 'credit' => 3],
        ['code' => 'CS102', 'title' => 'Data Structures', 'grade' => 'B+', 'credit' => 3],
        ['code' => 'CS103', 'title' => 'Discrete Math', 'grade' => 'A-', 'credit' => 2],
        ['code' => 'CS104', 'title' => 'Database Systems', 'grade' => 'B', 'credit' => 3],
    ];

    return view('transcript', compact('student', 'courses'));
});

// Products (simple, no DB)
Route::get('/products', function () {
    $products = [
        ['id'=>1,'name'=>'Lenovo IdeaPad 3','price'=>18500,'image'=>'https://m.media-amazon.com/images/I/71+umk6zTUL._AC_SL1500_.jpg','description'=>'8GB RAM, 512GB SSD'],
        ['id'=>2,'name'=>'Logitech M185','price'=>400,'image'=>'https://m.media-amazon.com/images/I/51n7UvQXkLL._AC_SL1500_.jpg','description'=>'Compact wireless mouse'],
        ['id'=>3,'name'=>'Samsung A15','price'=>7200,'image'=>'https://m.media-amazon.com/images/I/71Je4Gz7b6L._AC_SL1500_.jpg','description'=>'AMOLED display'],
        ['id'=>4,'name'=>'Sony WH-CH520','price'=>2500,'image'=>'https://m.media-amazon.com/images/I/61J6wV1kwrL._AC_SL1500_.jpg','description'=>'Wireless headphones'],
    ];
    return view('products', compact('products'));
});

// Calculator & GPA
Route::get('/calculator', fn() => view('calculator'));
Route::get('/gpa', function () {
    $courses = [
        ['code' => 'CS101','title'=>'Programming Fundamentals','credit'=>3],
        ['code' => 'CS102','title'=>'Data Structures','credit'=>3],
        ['code' => 'CS103','title'=>'Database Systems','credit'=>2],
        ['code' => 'CS104','title'=>'Web Development','credit'=>3],
    ];
    return view('gpa', compact('courses'));
});
use App\Http\Controllers\UserController;
Route::resource('users', UserController::class);
use App\Http\Controllers\GradeController;
Route::resource('grades', GradeController::class);
use App\Http\Controllers\QuestionController;

Route::resource('questions', QuestionController::class);

Route::get('/exam', [QuestionController::class, 'exam'])->name('exam.start');
Route::post('/exam/submit', [QuestionController::class, 'submitExam'])->name('exam.submit');