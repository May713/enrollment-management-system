<?php

use Illuminate\Support\Facades\Route;

/*
 | user route
 | routes are loaded by the RouteServiceProvider
*/

Route::get('/', 'Frontend\HomeController@index')->name('home');

Route::get('/announcement', 'Frontend\HomeController@indexAnnouncement')->name('announcement');
Route::get('/academic-programme', 'Frontend\HomeController@indexAcademicProgramme')->name('academic-programme');
Route::get('/history', 'Frontend\HomeController@indexHistory')->name('history');
Route::get('/contact-us', 'Frontend\HomeController@indexContactUs')->name('contact-us');

Route::get('/website/login', 'Frontend\HomeController@indexLogin')->name('website.login');

Route::get('/website/register', 'Frontend\HomeController@indexRegister')->name('website.register');

Route::post('/website/register', 'Frontend\HomeController@storeRegister')->name('register.store');

Route::get('/states', 'Frontend\HomeController@getStates')->name('getStates');

Route::get('/get-townships', 'Frontend\HomeController@getTownships')->name('getTownships');