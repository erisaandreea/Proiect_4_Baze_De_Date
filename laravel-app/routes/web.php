<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\PhotoController;


Route::any('/', [PageController::class, 'home'])->name('home');
Route::any('/about', [PageController::class, 'about'])->name('about');
Route::any('/projects', [PageController::class, 'projects'])->name('projects');
Route::any('/contact', [AuthController::class, 'login'])->name('login');
Route::any('/register', [AuthController::class, 'register'])->name('register');
Route::any('/logout', [AuthController::class, 'logout'])->name('logout');
Route::any('/admin', [AdminController::class, 'index'])->name('admin')->middleware('auth.admin');
Route::any('/welcome', [PageController::class, 'welcome'])->name('welcome');
Route::any('/admin/delete/{id}', [AdminController::class, 'deleteUser'])->name('admin.delete')->middleware('auth.admin');
Route::any('/admin/role/{id}', [AdminController::class, 'changeRole'])->name('admin.role')->middleware('auth.admin');
Route::any('/admin/logs', [AdminController::class, 'logs'])->name('admin.logs')->middleware('auth.admin');
Route::any('/projects', [PhotoController::class, 'index'])->name('projects');
Route::any('/photos/create', [PhotoController::class, 'create'])->name('photos.create')->middleware('auth.admin');
Route::any('/photos/store', [PhotoController::class, 'store'])->name('photos.store')->middleware('auth.admin');
Route::any('/photos/{id}/image', [PhotoController::class, 'image'])->name('photos.image');
Route::any('/photos/{id}/delete', [PhotoController::class, 'destroy'])->name('photos.delete')->middleware('auth.admin');
Route::any('/photos/{id}/update', [PhotoController::class, 'update'])->name('photos.update')->middleware('auth.admin');