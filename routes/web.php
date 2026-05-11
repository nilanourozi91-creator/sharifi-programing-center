<?php

use App\Livewire\Students\listtudents;
use App\Livewire\Teacher\listteachers;
use App\Livewire\Users\listUsers;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});
route::middleware(['auth'])->group(function() {
    route::get('/manage-user',listUsers::class)->name('users.index');
    route::get('/manage-student',listtudents::class)->name('students.index');
    route::get('/manage-teacher',listteachers::class)->name('teachers.index');
});

require __DIR__.'/auth.php';
