<?php
    use Illuminate\Support\Facades\Route;
    Route::post('/parent-record/store/{student?}', 'Backend\Students\Parent\ParentController@store')->name('parents.store');
    Route::delete('/delete/{parent?}', 'Backend\Students\Parent\ParentController@destroy')->name('parents.delete');
    Route::post('/update/{parent}', 'Backend\Students\Parent\ParentController@update')->name('parents.update');
?>