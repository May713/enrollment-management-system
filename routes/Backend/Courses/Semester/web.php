<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Courses\Semester\SemesterController@index')->name('semester.index');
    Route::get('create/{semester?}', 'Backend\Courses\Semester\SemesterController@create')->name('semester.create');
    Route::post('store/{semester?}', 'Backend\Courses\Semester\SemesterController@store')->name('semester.store');
    Route::get('edit/{semester}', 'Backend\Courses\Semester\SemesterController@edit')->name('semester.edit');
    Route::delete('delete/{semester?}', 'Backend\Courses\Semester\SemesterController@destroy')->name('semester.delete');
?>