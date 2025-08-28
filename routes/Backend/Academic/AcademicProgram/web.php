<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Academic\AcademicProgram\AcademicProgramController@index')->name('academicprogram.index');
    Route::post('/create', 'Backend\Academic\AcademicProgram\AcademicProgramController@storeAcademicProgram')->name('academicprogram.store');
    Route::delete('delete/{academic}', 'Backend\Academic\AcademicProgram\AcademicProgramController@destroy')->name('academicprogram.delete');
    Route::put('update/{name}', 'Backend\Academic\AcademicProgram\AcademicProgramController@update')->name('academicprogram.update');
    Route::post('/academic_assign/{academic_program}', 'Backend\Academic\AcademicProgram\AcademicProgramController@storeAcademicAssign')->name('academicprogram.academic_assign');
    Route::get('/academic_assign/{academic_program}', 'Backend\Academic\AcademicProgram\AcademicProgramController@showAcademicAssign')->name('show.academic_assign');

?>