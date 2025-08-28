<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Courses\Department\DepartmentController@index')->name('departments.index');
    Route::get('/report/{department?}', 'Backend\Courses\Department\DepartmentController@report')->name('departments.report');
    Route::get('create/{department?}', 'Backend\Courses\Department\DepartmentController@create')->name('departments.create');
    Route::get('edit/{department}', 'Backend\Courses\Department\DepartmentController@edit')->name('departments.edit');
    Route::post('store/{department?}', 'Backend\Courses\Department\DepartmentController@store')->name('departments.store');
    Route::delete('delete/{department?}', 'Backend\Courses\Department\DepartmentController@destroy')->name('departments.delete');
?>