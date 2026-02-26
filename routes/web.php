<?php

use App\Http\Controllers\UploadController;
use App\Models\Upload;
use Illuminate\Support\Facades\Route;

Route::view('/', 'upload_form');
Route::post('/upload', [UploadController::class, 'store']);

Route::get('/view/{task_uuid}', function ($task_uuid) {
    // 1. Get all uploads for this task
    $uploads = \App\Models\Upload::where('task_uuid', $task_uuid)->get();
    
    // 2. If the task doesn't exist at all in the DB, show 404
    if ($uploads->isEmpty()) {
        abort(404);
    }

    // 3. Get the expiration time from the first image in the set
    $expiresAt = $uploads->first()->expires_at;

    // 4. IMPORTANT: Check if CURRENT time is greater than EXPIRATION time
    if (now()->greaterThan($expiresAt)) {
        return view('expired'); // This shows your custom expired.blade.php
    }

    return view('view_image', compact('uploads'));
});