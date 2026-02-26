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

        // use api to validate image ...
        foreach ($request->file('images') as $file) {
            
            // AI SAFETY CHECK
            $response = \Illuminate\Support\Facades\Http::asMultipart()
                ->post('https://api.sightengine.com/1.0/check.json', [
                    'api_user'   => '1931557013', // Get from sightengine.com
                    'api_secret' => 'oeFiQyEG867UzBgeNnbxXT4fYkLNEx2E',
                    'media'      => fopen($file->getPathname(), 'r'),
                    'models'     => 'nudity,wad,offensive',
                ])->json();

            if ($response['status'] == 'success') {
                $reason = null;

                // Check for Weapons/Alcohol/Drugs (The Knife detector)
                if (($response['weapon'] ?? 0) > 0.5) { 
                    $reason = "weapons or dangerous items"; 
                }
                // Check for Nudity
                elseif (($response['nudity']['raw'] ?? 0) > 0.5) { 
                    $reason = "adult content/nudity"; 
                }
                // Check for Offensive/Gore
                elseif (($response['offensive']['prob'] ?? 0) > 0.5) { 
                    $reason = "offensive or violent content"; 
                }

                if ($reason) {
                    return back()->withErrors([
                        'images' => "Upload blocked: The AI detected {$reason} in one of your images."
                    ]);
                }
            }
            if ($response['status'] == 'failure') {
                return back()->withErrors(['images' => 'Safety server is busy. Please try again in a moment.']);
            }

            $path = $file->store('uploads', 'public');
            Upload::create([
                'uuid'       => (string) Str::uuid(),
                'task_uuid'  => $taskUuid,
                'title'      => $request->title,
                'path'       => $path,
                'expires_at' => $expiresAt,
            ]);
        }
        return redirect()->to('/view/' . $taskUuid);
    }
}