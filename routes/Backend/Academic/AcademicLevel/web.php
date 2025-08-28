<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Academic\AcademicLevel\AcademicLevelController@index')->name('academiclevel.index');
    Route::post('/store', 'Backend\Academic\AcademicLevel\AcademicLevelController@storeAcademicLevel')->name('academiclevel.store');
    Route::delete('delete/{academic}', 'Backend\Academic\AcademicLevel\AcademicLevelController@destroy')->name('academiclevel.delete');
    Route::put('update/{level}', 'Backend\Academic\AcademicLevel\AcademicLevelController@update')->name('academiclevel.update');
?>