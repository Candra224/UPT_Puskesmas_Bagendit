<?php
use App\Http\Controllers\Admin\{AuthController, ContentController, SettingController};
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'form'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/', [ContentController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings');
    Route::put('/pengaturan', [SettingController::class, 'update']);
    Route::resource('konten/{type}', ContentController::class)
        ->parameters(['{type}' => 'content'])->names('content')->except('show')
        ->whereIn('type', array_keys(\App\Models\Content::TYPES));
});
