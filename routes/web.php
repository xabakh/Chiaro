<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test', function () {
    return view('test');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('/register', function () {
    return view('register');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/jobs/{id}', function ($id) {
    return view('jobs.show');
});
Route::get('/skills', function () {
    return view('skills');
});

Route::get('/applications', function () {
    return view('applications');
});
Route::get('/', function () {
    return view('landing');
});
Route::get('/notifications', function () {
    return view('notifications');
});
Route::get('/recruiter/dashboard', function () {
    return view('recruiter.dashboard');
});
Route::get('/recruiter/jobs/new', function () {
    return view('recruiter.post-job');
});
Route::get('/recruiter/jobs/{id}/bench', function ($id) {
    return view('recruiter.bench');
});
Route::get('/recruiter/jobs/{id}/apps', function ($id) {
    return view('recruiter.applications');
});
Route::get('/admin', function () {
    return view('admin.dashboard');
});
Route::get('/admin/recruiters', function () {
    return view('admin.recruiters');
});
Route::get('/admin/documents', function () {
    return view('admin.documents');
});
Route::get('/upgrade', function () {
    return view('upgrade');
});
Route::get('/documents', function () {
    return view('documents');
});