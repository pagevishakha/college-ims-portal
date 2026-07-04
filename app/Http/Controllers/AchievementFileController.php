<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Support\Facades\Storage;

class AchievementFileController extends Controller
{
    public function show(Achievement $achievement)
    {
        $user = auth()->user();

        abort_unless(
            $user->isFaculty() || $user->isAdmin() || $achievement->user_id === $user->id,
            403
        );

        abort_unless(Storage::disk('public')->exists($achievement->file_path), 404);

        return Storage::disk('public')->response($achievement->file_path);
    }
}
