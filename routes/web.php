<?php

use App\Livewire\BS\{BanqueScolaire, Prets};
use App\Livewire\Operations\Index as Indexope;
use App\Livewire\Seances\Index as seance;
use App\Livewire\types\{index};
use App\Livewire\users\{Users};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
 * Routes for users
 */
Route::get('/users', Users::class)->name('users.index');
Route::get('/types', Index::class)->name('types.index');
Route::get('/ope', Indexope::class)->name('ope.index');
Route::get('/seances', seance::class)->name('seances.index');
Route::get('/bs', BanqueScolaire::class)->name('banque-scolaire.index');
Route::get('/pret-bs', Prets::class)->name('prets-bs.index');
