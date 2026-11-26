<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UnitController;
    use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonitoringController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('employees', EmployeeController::class);

    Route::post('/employees/{employee}/documents', [EmployeeDocumentController::class, 'store'])
        ->name('employees.documents.store');

    Route::get('/employees/documents/{employeeDocument}/download', [EmployeeDocumentController::class, 'download'])
        ->name('employees.documents.download');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::resource('units', UnitController::class);
    Route::resource('positions', PositionController::class);



Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::match(['put', 'patch'], '/employees/documents/{employeeDocument}', [EmployeeDocumentController::class, 'update'])
    ->name('employees.documents.update');



Route::get('/monitoring/str-sip', [MonitoringController::class, 'strSip'])
    ->name('monitoring.str-sip');
});

require __DIR__.'/auth.php';