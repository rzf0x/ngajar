<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\TodoList;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/todos', TodoList::class);
