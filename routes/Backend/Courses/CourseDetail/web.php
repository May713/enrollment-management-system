<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Courses\CourseDetail\CourseDetailController@index')->name('coursedetail.index');
?>