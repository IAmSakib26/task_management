<?php

use App\Http\Controllers\AssignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;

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
Route::get('/', [DashboardController::class, 'index'])->middleware(AuthMiddleware::class)->name('dashboard');

Route::get('/registration', function () {
    return view('auth.registration');
})->name('registration');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login',[UserController::class,'login'])->name('post.login');
Route::get('/logout',[UserController::class,'logout'])->name('logout');

Route::post('/registration',[UserController::class,'registration'])->name('post.registration');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::put('/projects/{project}', [ProjectController::class, 'update']);
Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

Route::post('/assign', [AssignController::class, 'store'])->name('assign.store');

Route::get('/tasks',[TaskController::class,'index'])->name('tasks.index')->middleware(AuthMiddleware::class);
Route::post('/tasks',[TaskController::class,'store'])->name('tasks.store')->middleware(AuthMiddleware::class);
Route::post('/tasks/update',[TaskController::class,'update'])->name('tasks.update')->middleware(AuthMiddleware::class);
Route::delete('/tasks/{task}',[TaskController::class,'destroy'])->name('tasks.destroy')->middleware(AuthMiddleware::class);
