<?php

use Illuminate\Support\Facades\Route;

Route::view('/chat', 'chat.index')
    ->middleware(['auth', 'verified'])
    ->name('chat.index');
