<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Students\Student\StudentController@index')
    ->name('students.index');
    Route::post('store/{student?}', 'Backend\Students\Student\StudentController@store')
    ->name('students.store');
    ?>

