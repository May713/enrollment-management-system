<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', 'Auth\NewController@index')->name('user.index');
Route::post('/user/login', 'Auth\NewController@login')->name('user.login');
Route::get('/user/logout', 'Auth\NewController@logout')->name('user.logout');

Route::post('/viewAsSelected', 'Auth\NewController@viewAsSelected')->name('view.as.selected');
