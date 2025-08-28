<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Courses\Teacher\TeacherController@index')->name('teachers.index');
    Route::get('/report/{teacher?}', 'Backend\Courses\Teacher\TeacherController@report')->name('teachers.report');
    Route::get('create/{teacher?}', 'Backend\Courses\Teacher\TeacherController@create')->name('teachers.create');
    Route::get('edit/{teacher}', 'Backend\Courses\Teacher\TeacherController@edit')->name('teachers.edit');
    Route::post('store/{teacher?}', 'Backend\Courses\Teacher\TeacherController@store')->name('teachers.store');
    Route::delete('delete/{teacher?}', 'Backend\Courses\Teacher\TeacherController@destroy')->name('teachers.delete');
?>