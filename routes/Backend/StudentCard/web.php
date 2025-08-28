<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\StudentCard\StudentCardController@index')->name('student-cards.index');
    Route::get('/generate-card/{id}', 'Backend\StudentCard\StudentCardController@generateCard')->name('student-cards.generate');
    Route::get('/preview-card/{id}', 'Backend\StudentCard\StudentCardController@previewCard')->name('student-cards.preview');
    Route::get('student-cards/filter', 'Backend\StudentCard\StudentCardController@filter')->name('student-cards.filter');
    Route::get('/student-cards/export', 'Backend\StudentCard\StudentCardController@export')->name('student-cards.export');
?>