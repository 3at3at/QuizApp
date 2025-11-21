<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuizController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/quiz', [QuizController::class,'start'])->name('quiz.start');
    Route::post('/quiz/start', [QuizController::class,'begin'])->name('quiz.begin');
    Route::get('/quiz/question', [QuizController::class,'showQuestion'])->name('quiz.question');
    Route::post('/quiz/answer', [QuizController::class,'submitAnswer'])->name('quiz.answer');
    Route::post('/quiz/back', [QuizController::class,'previousQuestion'])->name('quiz.back');
    Route::get('/quiz/result', [QuizController::class,'result'])->name('quiz.result');
});