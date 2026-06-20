<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Patient\AuthController;
use App\Http\Controllers\Patient\MedicationReminderController;
use App\Http\Controllers\Patient\MedicalRecordController;
use App\Http\Controllers\Patient\MedicineSearchController;
use App\Http\Controllers\Patient\PatientCenterApiController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'patient'])->prefix('patient')->name('patient.')->group(function () {

    Route::get('/complete-profile', function () {
        return view('patient.complete-profile');
    })->name('complete-profile')->middleware('auth');

    Route::post('/complete-profile', [AuthController::class, 'completeProfile'])->name('complete-profile.submit')->middleware('auth');

    Route::get('/medicines', [MedicineSearchController::class, 'search'])->name('medicines.search');
    Route::get('/medicines/{id}', [MedicineSearchController::class, 'show'])->name('medicines.show');


    Route::delete('/medical-record/{id}', [MedicalRecordController::class, 'destroyMedicalEntry'])->name('medical-record.destroy');
    Route::get('/medical-record', [MedicalRecordController::class, 'showRecord'])->name('medical-record.show');
    Route::get('/medical-record/get-medicines/{disease_id}', [MedicalRecordController::class, 'getMedicinesByDisease'])->name('medical-record.get-medicines');
    Route::get('/healthcare-centers', [PatientCenterApiController::class, 'index'])->name('healthcare-centers');
    Route::post('/medical-record/add', [MedicalRecordController::class, 'addMedicalEntry'])->name('medical-record.add');
    Route::put('/medical-record/update/{id}', [MedicalRecordController::class, 'updateMedicalEntry'])->name('medical-record.update');


    Route::get('/reminders', [MedicationReminderController::class, 'index'])->name('reminders.index');
    Route::post('/reminders', [MedicationReminderController::class, 'store'])->name('reminders.store');
    Route::put('/reminders/{id}', [MedicationReminderController::class, 'update'])->name('reminders.update');
    Route::delete('/reminders/{id}', [MedicationReminderController::class, 'destroy'])->name('reminders.destroy');

    Route::get('/profile-settings', [PatientProfileController::class, 'show'])->name('profile');
    Route::post('/profile-settings/update', [PatientProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile-settings/password', [PatientProfileController::class, 'changePassword'])->name('profile.password');
});
Route::middleware(['auth', App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('medicines', MedicineController::class);
    // مسارات إضافية للتفعيل والتعطيل
    Route::patch('users/{id}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::patch('users/{id}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
});
Route::post('/notifications/{id}/mark-as-read', function (\Illuminate\Http\Request $request, $id) {
    // استخدمنا الـ request بدلاً من auth() لكي يفهم المحرر نوع المستخدم
    $notification = $request->user()->notifications()->find($id);

    if ($notification) {
        $notification->markAsRead();
    }

    return response()->json(['success' => true]);
})->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__ . '/auth.php';
