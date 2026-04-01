<?php

use App\Livewire\BA\{BanqueAnnuelle, Dashboard as BADashboard, Prets as BAPrets};
use App\Livewire\BS\{BanqueScolaire, Dashboard as BSDashboard, Prets};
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
Route::get('/bs', BSDashboard::class)->name('banque-scolaire.index');
Route::get('/bs/cotisations', BanqueScolaire::class)->name('banque-scolaire.cotisations');
Route::get('/pret-bs', Prets::class)->name('prets-bs.index');

// Banque Annuelle
Route::get('/ba', BADashboard::class)->name('banque-annuelle.index');
Route::get('/ba/cotisations', BanqueAnnuelle::class)->name('banque-annuelle.cotisations');
Route::get('/pret-ba', BAPrets::class)->name('prets-ba.index');
