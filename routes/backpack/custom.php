<?php

use Illuminate\Support\Facades\Route;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\CRUD.
// Routes you generate using Backpack\Generators will be placed here.

Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    'namespace' => 'App\Http\Controllers\Admin',
], function () { // custom admin routes
    
    // All authenticated users can access these routes
    // Role-based access control is handled in individual controllers
    Route::crud('user', 'UserCrudController');
    Route::crud('student', 'StudentCrudController');
    Route::crud('investor', 'InvestorCrudController');
    Route::crud('mentor', 'MentorCrudController');
    Route::crud('project', 'ProjectCrudController');
    
    // Export routes for all CRUD controllers
    Route::get('user/export/excel', [App\Http\Controllers\Admin\UserCrudController::class, 'exportToExcel'])->name('user.export.excel');
    Route::get('user/export/csv', [App\Http\Controllers\Admin\UserCrudController::class, 'exportToCsv'])->name('user.export.csv');
    
    Route::get('student/export/excel', [App\Http\Controllers\Admin\StudentCrudController::class, 'exportToExcel'])->name('student.export.excel');
    Route::get('student/export/csv', [App\Http\Controllers\Admin\StudentCrudController::class, 'exportToCsv'])->name('student.export.csv');
    
    Route::get('investor/export/excel', [App\Http\Controllers\Admin\InvestorCrudController::class, 'exportToExcel'])->name('investor.export.excel');
    Route::get('investor/export/csv', [App\Http\Controllers\Admin\InvestorCrudController::class, 'exportToCsv'])->name('investor.export.csv');
    
    Route::get('mentor/export/excel', [App\Http\Controllers\Admin\MentorCrudController::class, 'exportToExcel'])->name('mentor.export.excel');
    Route::get('mentor/export/csv', [App\Http\Controllers\Admin\MentorCrudController::class, 'exportToCsv'])->name('mentor.export.csv');
    
    Route::get('project/export/excel', [App\Http\Controllers\Admin\ProjectCrudController::class, 'exportToExcel'])->name('project.export.excel');
    Route::get('project/export/csv', [App\Http\Controllers\Admin\ProjectCrudController::class, 'exportToCsv'])->name('project.export.csv');
    
    // Analytics dashboard route
    Route::get('analytics', [App\Http\Controllers\AnalyticsController::class, 'dashboard'])->name('backpack.analytics');
    
    // File upload routes removed - using Backpack's built-in upload system
    
}); // this should be the absolute last line of this file

/**
 * DO NOT ADD ANYTHING HERE.
 */
