<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/main', 'App\Http\Controllers\MainController@index')->name('main.index');
Route::get('/about', 'App\Http\Controllers\AboutController@index')->name('about.index');
Route::get('/contacts', 'App\Http\Controllers\ContactController@index')->name('contact.index');

Route::get('/posts/update', 'App\Http\Controllers\PostController@update');
Route::get('/posts/delete', 'App\Http\Controllers\PostController@delete');
Route::get('/posts/first_or_create', 'App\Http\Controllers\PostController@firstOrCreate');
Route::get('/posts/update_or_create', 'App\Http\Controllers\PostController@updateOrCreate');

//Post routes
Route::get('/posts', 'App\Http\Controllers\PostController@index')->name('posts.index');
Route::get('/posts/create', 'App\Http\Controllers\PostController@create')->name('posts.create');
Route::post('/posts', 'App\Http\Controllers\PostController@store')->name('posts.store');
Route::get('/posts/{post}', 'App\Http\Controllers\PostController@show')->name('posts.show');
Route::get('/posts/{post}/edit', 'App\Http\Controllers\PostController@edit')->name('posts.edit');
Route::patch('/posts/{post}/', 'App\Http\Controllers\PostController@update')->name('posts.update');
Route::delete('/posts/{post}/', 'App\Http\Controllers\PostController@destroy')->name('posts.destroy');

//Car routes
Route::get('/cars', 'App\Http\Controllers\CarsController@index')->name('cars.index');
Route::get('/cars/create', 'App\Http\Controllers\CarsController@create')->name('cars.create');
Route::post('/cars', 'App\Http\Controllers\CarsController@store')->name('cars.store');
Route::get('/cars/{car}', 'App\Http\Controllers\CarsController@show')->name('cars.show');
Route::get('/cars/{car}/edit', 'App\Http\Controllers\CarsController@edit')->name('cars.edit');
Route::patch('/cars/{car}/', 'App\Http\Controllers\CarsController@update')->name('cars.update');
Route::delete('/cars/{car}/', 'App\Http\Controllers\CarsController@destroy')->name('cars.destroy');

//Person routes
Route::get('/persons', 'App\Http\Controllers\PersonController@index')->name('persons.index');
Route::get('/persons/create', 'App\Http\Controllers\PersonController@create')->name('persons.create');
Route::post('/persons', 'App\Http\Controllers\PersonController@store')->name('persons.store');
Route::get('/persons/{person}', 'App\Http\Controllers\PersonController@show')->name('persons.show');
Route::get('/persons/{person}/edit', 'App\Http\Controllers\PersonController@edit')->name('persons.edit');
Route::patch('/persons/{person}/', 'App\Http\Controllers\PersonController@update')->name('persons.update');
Route::delete('/persons/{person}/', 'App\Http\Controllers\PersonController@destroy')->name('persons.destroy');
