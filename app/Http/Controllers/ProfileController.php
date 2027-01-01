<?php

namespace App\Http\Controllers;

use App\Helpers\AvatarHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|in:' . implode(',', array_keys(AvatarHelper::all())),
        ]);

        Auth::user()->update(['avatar' => $request->avatar]);
        return back()->with('success', 'Avatar teman PEKA kamu berhasil diganti!');
    }
}