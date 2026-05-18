<?php

use App\Livewire\Admin\CourseManager;
use App\Livewire\Courses\CourseList;
use App\Livewire\Courses\MyRegistrations;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect('/login'));
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Redirect root to the right dashboard based on role
    Route::get('/', function () {
        if (Auth::check()) {
            return Gate::allows('view-admin', Auth::user())
                ? redirect('/admin/courses')
                : redirect('/courses');
        }

        return view('welcome');
    })->name('home');

    /*
    |----------------------------------------------------------------------
    | Student Routes
    |----------------------------------------------------------------------
    */
    Route::middleware('App\Http\Middleware\EnsureIsStudent')->group(function () {
        Route::get('/courses', CourseList::class)->name('courses.index');
        Route::get('/my-registrations', MyRegistrations::class )->name('courses.my-registrations');
    });

    /*
    |----------------------------------------------------------------------
    | Admin Routes
    |----------------------------------------------------------------------
    */
    Route::middleware('can:view-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/courses', CourseManager::class)->name('courses.index');
    });

});

require __DIR__.'/auth.php';