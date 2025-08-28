<?php

use Illuminate\Support\Facades\Route;

/*
 | user route
 | routes are loaded by the RouteServiceProvider
*/

Route::get('/list', 'User\NewController@index')->name('users.list');
Route::get('/report/{user?}', 'User\NewController@report')->name('users.report');
Route::get('create/{user?}', 'User\NewController@create')->name('users.create');
Route::get('edit/{user}', 'User\NewController@edit')->name('users.edit');
Route::post('store/{user?}', 'User\NewController@store')->name('users.store');
Route::delete('delete/{user?}', 'User\NewController@destroy')->name('users.delete');

