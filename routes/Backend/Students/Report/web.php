<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/report', 'Backend\Students\Student\EntranceController@studentReport')->name('student.report');
?>