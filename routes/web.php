<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('student', 'StudentController2');

Route::get('student', 'StudentController2@index')->name('student.index'); 
Route::post('student', 'StudentController2@store')->name('student.store'); 
Route::post('student/create', 'StudentController2@create')->name('student.create'); 
Route::get('student/{id}', 'StudentController2@show')->name('student.show'); 
Route::patch('student/{id}', 'StudentController2@update')->name('student.update'); 
Route::delete('student/{id}', 'StudentController2@destroy')->name('student.destroy'); 
Route::get('student/{id}/edit', 'StudentController2@edit')->name('student.edit'); 