<?php
    use Illuminate\Support\Facades\Route;
    Route::get('/index', 'Backend\Enrollment\EnrollmentController@index')->name('enrollments.index');
    Route::get('/report/{enrollment?}', 'Backend\Enrollment\EnrollmentController@report')->name('enrollments.report');
    Route::get('create/{teacher?}', 'Backend\Enrollment\EnrollmentController@create')->name('enrollments.create');
    Route::get('edit/{teacher}', 'Backend\Enrollment\EnrollmentController@edit')->name('enrollments.edit');
    Route::post('store/{enrollment?}', 'Backend\Enrollment\EnrollmentController@store')->name('enrollments.store');
    Route::delete('delete/{teacher?}', 'Backend\Enrollment\EnrollmentController@destroy')->name('enrollments.delete');
    Route::get('/list', 'Backend\Enrollment\EnrollmentListController@showList')->name('enrollments.list');
    Route::post('approve/{enrollment?}', 'Backend\Enrollment\EnrollmentActionController@approvedAction')->name('enrollments.approve');
    Route::get('student-records/{student}', 'Backend\Enrollment\EnrollmentController@showStudentRecords')->name('student-records.show');
    Route::get('parent-info/{student}', 'Backend\Enrollment\EnrollmentController@showParentInfo')->name('enrollments.parent_info');


    Route::get('/student/list', 'Backend\Student\StudentCheckingController@index')->name('student.list.checking');
    Route::post('student/approve/{studentId}', 'Backend\Student\StudentCheckingController@approve')->name('student.approve');

?>