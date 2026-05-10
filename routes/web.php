<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('index');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/home', function () {
    return view('home');
})->name('home');
Route::get('/equipments_certificates', function () {
    return view('equipments_certificates');
})->name('equipments_certificates');
Route::get('/equipments_certificates/certificateequipments', function () {
    return view('certificateequipments.certificate_equipment1d');
})->name('certificate_equipment1d');
Route::get('/equipments_certificates/certificateequipments3c', function () {
    return view('certificateequipments.certificate_equipments3c');
})->name('certificate_equipment3c');
Route::get('/equipments_certificates/certificateequipment1b3', function () {
    return view('certificateequipments.certificate_equipment1b3');
})->name('certificate_equipment1b3');
Route::get('/equipments_certificates/certificateequipment1a3', function () {
    return view('certificateequipments.certificate_equipment1a3');
})->name('certificate_equipment1a3');
