<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('auth.welcome'))->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PlannerController::class, 'show'])->name('dashboard');
    Route::get('/tasks', [PlannerController::class, 'show'])->name('tasks.index');
    Route::get('/tasks/create', [PlannerController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [PlannerController::class, 'edit'])->name('tasks.edit');
    Route::post('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::post('/tasks/{task}/delete', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::get('/calendar', [PlannerController::class, 'show'])->name('calendar');
    Route::get('/focus', [PlannerController::class, 'show'])->name('focus');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
