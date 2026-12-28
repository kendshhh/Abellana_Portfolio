<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['portfolio.access'])->group(function () {
    Route::view('/', 'portfolio-react')->name('home');
    Route::view('/projects', 'portfolio-react')->name('projects.index');
    Route::view('/experiences', 'portfolio-react')->name('experiences.index');
    Route::view('/educations', 'portfolio-react')->name('educations.index');
    Route::view('/skills', 'portfolio-react')->name('skills.index');
    Route::view('/contacts', 'portfolio-react')->name('contacts.index');

    Route::fallback(static fn () => response()->view('portfolio-react'));
});
