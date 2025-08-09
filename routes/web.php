<?php

use App\Http\Controllers\CompanyCategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('category', [CompanyCategoryController::class, 'index'])->name('category.index');
Route::post('category/store', [CompanyCategoryController::class, 'store'])->name('category.store');
Route::get('category/{id}', [CompanyCategoryController::class, 'edit'])->name('category.edit');
Route::put('category/{id}/update', [CompanyCategoryController::class, 'update'])->name('category.update');
Route::delete('category/{id}/delete', [CompanyCategoryController::class, 'destroy'])->name('category.destroy');

Route::get('company', [CompanyController::class, 'index'])->name('company.index');
Route::post('company/store', [CompanyController::class, 'store'])->name('company.store');
Route::get('company/{id}', [CompanyController::class, 'edit'])->name('company.edit');
Route::put('company/{id}/update', [CompanyController::class, 'update'])->name('company.update');
Route::delete('company/{id}/delete', [CompanyController::class, 'destroy'])->name('company.destroy');



