<?php

use App\Livewire\CourseRegistration;
use App\Livewire\CourseRoster;
use App\Livewire\CreateCourse;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Livewire\EditCourse;
use App\Livewire\ListCourses;


Route::view('/', 'welcome')->name('home');
Route::view('/', 'welcome')->name('dashboard');

// --- ADMIN ROUTES ---
// Protected by 'auth' AND our new 'view-admin' gate
Route::middleware(['auth', 'can:view-admin'])->group(function () {
    Route::get('/admin/courses', ListCourses::class)->name('courses.index');
    Route::get('/admin/courses/create', CreateCourse::class)->name('courses.create');
    Route::get('/admin/courses/{course}/edit', EditCourse::class)->name('courses.edit');
    Route::get('/admin/courses/{course}/roster', CourseRoster::class)->name('courses.roster');
});

// --- STUDENT ROUTES ---
// Only needs 'auth' (you could make a 'view-student' gate if you want to be strict!)
Route::middleware(['auth'])->group(function () {
    Route::get('/student/portal', CourseRegistration::class)->name('student.portal');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});


require __DIR__.'/auth.php';
