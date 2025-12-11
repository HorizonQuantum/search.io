<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function showProfile(){
        $name = Auth::user()->name;
        $email = Auth::user()->email;
        $created_at = Auth::user()->created_at;

        return view('admin.profile.profile', [
            'name' => $name,
            'email' => $email,
            'created_at' => $created_at,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        // Update data user
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = auth()->user();

        if ($request->hasFile('profile_photo')) {

            // Delete foto lama
            if ($user->profile_photo && file_exists(public_path('storage/'.$user->profile_photo))) {
                unlink(public_path('storage/'.$user->profile_photo));
            }

            // Upload foto baru
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $path;
        }

        $user->save();

        return back()->with('success', 'Foto profil berhasil diperbarui');
    }

}
