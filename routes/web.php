<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\PostList;
use App\Livewire\PostForm;

Route::get('/', PostList::class)->name('posts.index');
Route::get('/create', PostForm::class)->name('posts.create');
