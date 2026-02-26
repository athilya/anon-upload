<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UploadController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'images.*' => 'required|image|max:10240',
            'title'    => 'required|string|max:100',
            'duration' => 'required|integer|min:1',
            'unit'     => 'required|in:minutes,hours,days,years'
        ]);

        $taskUuid = (string) Str::uuid();
        $duration = (int) $request->duration;
        
        $expiresAt = match($request->unit) {
            'minutes' => now()->addMinutes($duration),
            'hours'   => now()->addHours($duration),
            'days'    => now()->addDays($duration),
            'years'   => now()->addYears($duration),
        };

        foreach ($request->file('images') as $file) {
            $path = $file->store('uploads', 'public');
            Upload::create([
                'uuid'      => (string) Str::uuid(),
                'task_uuid' => $taskUuid,
                'title'     => $request->title,
                'path'      => $path,
                'expires_at' => $expiresAt,
            ]);
        }

        return redirect()->to('/view/' . $taskUuid);
    }
}