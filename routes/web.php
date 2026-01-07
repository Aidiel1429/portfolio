<?php

use App\Livewire\User\About;
use App\Livewire\User\Beranda;
use App\Livewire\User\Certificates;
use App\Livewire\User\Contact;
use App\Livewire\User\Projects;
use Illuminate\Support\Facades\Route;

Route::get('/', Beranda::class)->name('home');
Route::get('/about', About::class)->name('about');
Route::get('/certificates', Certificates::class)->name('certificates');
Route::get('/projects', Projects::class)->name('projects');
Route::get('/contact', Contact::class)->name('contact');
