<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\AuthController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalBooks = \App\Models\Book::count();
        $totalStudents = \App\Models\Student::count();
        $issuedBooks = \App\Models\Issue::where('status', 'issued')->count();
        $overdueBooks = \App\Models\Issue::where('status', 'issued')
            ->where('due_date', '<', now())
            ->count();
            
        return view('dashboard', compact('totalBooks', 'totalStudents', 'issuedBooks', 'overdueBooks'));
    })->name('dashboard');

    // Book routes
    Route::resource('books', BookController::class);
    
    // Student routes
    Route::resource('students', StudentController::class);
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    
    // Issue routes
    Route::get('/issue/book', [IssueController::class, 'issueBook'])->name('issue.book');
    Route::post('/issue/store', [IssueController::class, 'storeIssue'])->name('issue.store');
    Route::get('/return/book', [IssueController::class, 'returnBook'])->name('return.book');
    Route::post('/return/{issue}', [IssueController::class, 'storeReturn'])->name('return.store');
});