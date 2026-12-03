<?php

use Illuminate\Support\Facades\Route;

// หน้าแนะนำรายวิชา (GIS) - ตั้งเป็นหน้าแรกด้วย
Route::get('/', function () {
    return view('gis');
})->name('gis');

Route::get('/gis', function () {
    return view('gis');
})->name('gis.index');

// หน้าประวัติผู้จัดทำ (Bio)
Route::get('/bio', function () {
    return view('bio');
})->name('bio');

// หน้ารายการงานของรายวิชา (Assignment)
Route::get('/assignment', function () {
    return view('assignment');
})->name('assignment');