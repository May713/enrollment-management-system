<?php
    use Illuminate\Support\Facades\Route;
    
    Route::post('/record/store/{student}', 'Backend\Students\StudentRecord\StudentRecordController@store')->name('student-records.store');
    Route::delete('/delete/{studentRecord?}', 'Backend\Students\StudentRecord\StudentRecordController@destroy')->name('student-records.delete');
    Route::post('/record/update/{studentRecord}', 'Backend\Students\StudentRecord\StudentRecordController@update')->name('student-records.update');
?>