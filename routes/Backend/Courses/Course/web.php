<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Courses\Course\CourseController@index')->name('course.index');
    Route::post('/store/{course?}', 'Backend\Courses\Course\CourseController@store')->name('course.store');
    Route::post('/update/{course?}', 'Backend\Courses\Course\CourseController@update')->name('course.edit');
    Route::delete('/delete/{course?}', 'Backend\Courses\Course\CourseController@destroy')->name('course_info.delete');
    Route::post('/teacher_assign/{course}', 'Backend\Courses\Course\CourseController@storeTeacherAssign')->name('course.teacher_assign');
    Route::get('/teacher_assign/{course}', 'Backend\Courses\Course\CourseController@showTeacherAssign')->name('show.teacher_assign');
?>
