<?php

use App\Livewire\ArticleShow;
use App\Livewire\Home;
use App\Livewire\PageShow;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');

Route::get('/artikel/{post:slug}', ArticleShow::class)->name('articles.show');

Route::get('/tag/{tag:slug}', Home::class)->name('tags.show');

Route::get('/kategori/{category:slug}', Home::class)->name('categories.show');

Route::get('/halaman/{page:slug}', PageShow::class)->name('pages.show');
