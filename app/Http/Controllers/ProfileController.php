<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user()->load('department'),
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the authenticated user's profile photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $newPhotoPath = $validated['profile_photo']->store('profile-photos/'.$user->getKey(), 'public');

        if (! is_string($newPhotoPath)) {
            throw new RuntimeException('Unable to store the uploaded profile photo.');
        }

        $previousPhotoPath = $user->profile_photo_path;
        $user->profile_photo_path = $newPhotoPath;
        $user->save();

        if ($previousPhotoPath !== null && str_starts_with($previousPhotoPath, 'profile-photos/'.$user->getKey().'/')) {
            Storage::disk('public')->delete($previousPhotoPath);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-photo-updated');
    }

    /**
     * Remove the authenticated user's profile photo.
     */
    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user = $request->user();
        $photoPath = $user->profile_photo_path;

        $user->profile_photo_path = null;
        $user->save();

        if ($photoPath !== null && str_starts_with($photoPath, 'profile-photos/'.$user->getKey().'/')) {
            Storage::disk('public')->delete($photoPath);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-photo-removed');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->profile_photo_path !== null && str_starts_with($user->profile_photo_path, 'profile-photos/'.$user->getKey().'/')) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
