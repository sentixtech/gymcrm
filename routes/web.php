<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Public Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/plans', [HomeController::class, 'plans'])->name('plans');
Route::get('/bmi', [HomeController::class, 'bmi'])->name('bmi');
Route::get('/trainers', [HomeController::class, 'trainers'])->name('trainers');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [HomeController::class, 'blogDetail'])->name('blog.detail');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');
Route::get('/policies/{type}', [HomeController::class, 'policies'])->name('policies');

// Unified Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'storeRegister']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Dashboard Portal (Unified Portal: Admin, Trainers, Members)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/water-intake', [DashboardController::class, 'waterIntake'])->name('admin.water-intake');
    Route::post('/admin/weight-log', [DashboardController::class, 'weightLog'])->name('admin.weight-log');
    
    // Member Management
    Route::get('/admin/members', [DashboardController::class, 'members'])->name('admin.members');
    Route::post('/admin/members', [DashboardController::class, 'memberStore'])->name('admin.members.store');
    
    // Invoices & Billing
    Route::get('/admin/invoices', [DashboardController::class, 'invoices'])->name('admin.invoices');
    Route::post('/admin/invoices', [DashboardController::class, 'invoiceStore'])->name('admin.invoices.store');
    Route::post('/admin/invoices/{invoice}/payments', [DashboardController::class, 'collectPayment'])->name('admin.payments.collect');
    
    // Attendance Logs
    Route::get('/admin/attendances', [DashboardController::class, 'attendances'])->name('admin.attendances');
    Route::post('/admin/attendances/scan', [DashboardController::class, 'attendanceScan'])->name('admin.attendances.scan');
    
    // Settings & CMS Configurations
    Route::get('/admin/settings', [DashboardController::class, 'settings'])->name('admin.settings');
    Route::post('/admin/settings/update', [DashboardController::class, 'settingsUpdate'])->name('admin.settings.update');
    Route::post('/admin/settings/cms', [DashboardController::class, 'cmsUpdate'])->name('admin.settings.cms');
});
