<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/entrance/list', 'Backend\Students\EntranceController@studentEntrance')->name('student.entrance');
    Route::post('/entrance/import', 'Backend\Students\EntranceController@studentImport')->name('entrance.import');
    Route::get('/register/list', 'Backend\Students\StudentRegisterController@showStudentRegister')->name('student.register_list');
?>