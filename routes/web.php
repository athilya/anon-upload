<?php

use App\Http\Controllers\UploadController;
use App\Models\Upload;
use Illuminate\Support\Facades\Route;

Route::view('/', 'upload_form');
Route::post('/upload', [UploadController::class, 'store']);

// 1. Update View Route
Route::get('/view/{task_uuid}', function ($task_uuid) {
    $uploads = Upload::where('task_uuid', $task_uuid)->get();
    
    if ($uploads->isEmpty()) abort(404);

    // CHECK IF BLOCKED
    if ($uploads->first()->is_blocked) {
        return view('blocked'); // Create a simple blocked.blade.php
    }

    if (now()->greaterThan($uploads->first()->expires_at)) {
        return view('expired');
    }

    return view('view_image', compact('uploads'));
});

// 2. Add Report Route
Route::post('/report/{task_uuid}', function ($task_uuid) {
    $task = Upload::where('task_uuid', $task_uuid);
    $task->increment('report_count');

    // Auto-block if 3 or more people report it
    if ($task->first()->report_count >= 3) {
        $task->update(['is_blocked' => true]);
    }

    return response()->json(['success' => true]);
});