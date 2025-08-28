<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Academic\AcademicProgramLevel\AcademicProgramLevelController@index')->name('Academicprogramlevel.index');
?>