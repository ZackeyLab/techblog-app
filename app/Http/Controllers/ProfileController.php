<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function file(Profile $profile)
    {
        $disk = Storage::disk('users');

        abort_unless($profile->avatar, 404);
        abort_unless($disk->exists($profile->avatar), 404);

        return $disk->response($profile->avatar);
    }
}