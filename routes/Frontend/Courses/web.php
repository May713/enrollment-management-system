<?php

use Illuminate\Support\Facades\Route;

Route::get('/index', 'Frontend\Courses\CourseController@index')->name('frontend.courses.index');
Route::get('/show', 'Frontend\Courses\CourseController@show')->name('frontend.courses.show');
Route::get('/display', 'Frontend\Courses\CourseController@display')->name('frontend.courses.display');
?>
