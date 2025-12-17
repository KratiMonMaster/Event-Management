<?php

use Illuminate\Support\Facades\Route;

// Home Page
Route::get('/', function () {
    return view('home');
})->name('home'); // <-- Add name

// Portfolio Page
Route::get('/portfolio', function () {
    return view('portfolio');
})->name('portfolio'); // <-- Add name

// Services Page
Route::get('/services', function () {
    return view('services');
})->name('services'); // <-- Add name

// About Page
Route::get('/about', function () {
    return view('about');
})->name('about'); // <-- Add name

// Contact Page
Route::get('/contact', function () {
    return view('contact');
})->name('contact'); // <-- Add name