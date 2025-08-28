<?php
use Illuminate\Support\Facades\Route;


/**
 * permission user
*/
Route::get('/index', 'User\UserPermissionController@index')->name('user_permission.index');
Route::get('/create/{user}', 'User\UserPermissionController@create')->name('user_permission.create');
Route::post('/store/{user}', 'User\UserPermissionController@store')->name('user_permission.store');
