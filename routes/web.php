<?php

use App\Livewire\Operations\Index as Indexope;
use App\Livewire\Seances\Index as seance;
use App\Livewire\users\{Users, UsersCreate, UsersEdit};
use App\Livewire\types\{index};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
 * Routes for users
 */
Route::get('/users', Users::class)->name('users.index');
Route::get('/users-create', UsersCreate::class)->name('users.create');
Route::get('/users-edit/{user}', UsersEdit::class)->name('users.edit');

// Routes for types
Route::get('/types', Index::class)->name('types.index');
Route::get('/ope', Indexope::class)->name('ope.index');
Route::get('/seances', seance::class)->name('seances.index');
