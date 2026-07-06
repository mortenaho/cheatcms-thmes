<?php

use Illuminate\Support\Facades\Route;

Route::get('/{locale?}', 'HomeController@index');
Route::get('/{locale}/posts', 'PostController@posts');
Route::get('/{locale}/post/{id}/{slug?}', 'PostController@post');
Route::get('/{locale}/contact-us', 'HomeController@contactUs');
Route::get('/{locale}/contact_us', 'HomeController@contactUs');
Route::get('/{locale}/about-us', 'HomeController@aboutUs');
Route::get('/{locale}/about_us', 'HomeController@aboutUs');
Route::get('/{locale}/category/{id}/{slug?}', 'CategoryController@index');

Route::post('/home/contact_us', 'HomeController@contactSendMessage');
