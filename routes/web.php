<?php

use App\Http\Middleware\CheckLanguage;
use App\Livewire\Home;
use App\Livewire\Impress;
use App\Livewire\OpenSource;
use App\Livewire\Privacy;
use App\Livewire\Projects;
use Illuminate\Support\Facades\Route;

Route::middleware(CheckLanguage::class)->group(function () {
    Route::get('/', Home::class)->name('home');
    Route::get('opensource', OpenSource::class)->name('opensource');
    Route::get('projects', Projects::class)->name('projects');
    Route::get('impress', Impress::class)->name('impress');
    Route::get('privacy', Privacy::class)->name('privacy');

    Route::get('language/{lang}', function ($lang) {
        cookie()->queue('language', $lang, 60 * 24 * 365); // Set cookie for 1 year
        return redirect()->back();
    })->name('set-language');
});
