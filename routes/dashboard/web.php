<?php
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', 'Dashboard\NewController@index')->name('dashboard');

?>