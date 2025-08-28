<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Academic\AcademicYear\AcademicYearController@index')->name('academicyear.index');
    Route::post('/create', 'Backend\Academic\AcademicYear\AcademicYearController@storeAcademicYear')->name('academicyear.store');
    Route::delete('delete/{academic?}', 'Backend\Academic\AcademicYear\AcademicYearController@destroy')->name('academic.year.delete');

    Route::put('update/{year}', 'Backend\Academic\AcademicYear\AcademicYearController@update')->name('academicyear.update');

?>