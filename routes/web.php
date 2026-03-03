<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});  

// Route::get('/halo', function () {
//     return view('tugas1');
// });
// Route::get('/Wanita', function () {
//     return view('tugas2');
// });

// Route::get('/home', function () {
//     return view('home');
// });

// Route::get('/tentang', function () {
//     return view('tentang');
// });

// Route::get('/laki', function () {
//     return view('laki');
// });
 
// Route::get('/perempuan', function () {
//     return view('cewe');
// });

// Route::get('/kontak', function () {
//     return view('kontak');
// });

Route::get('/Sepatu', function () {
    return view('Sepatu');
});

Route::get('/Sandal', function () {
    return view('Sandal');
});

Route::get('/Tas', function () {
    return view('Tas');
});

Route::get('/Aksesoris', function () {
    return view('Aksesoris');
});

Route::get('/Pakaian', function () {
    return view('Pakaian');
});