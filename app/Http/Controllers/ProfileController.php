<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $request->validate([

            'name' => ['required','string','max:255'],

            'email' => ['required','email'],

            'phone' => ['nullable','string','max:20'],

            'country' => ['nullable','string'],

            'state' => ['nullable','string'],

            'lga' => ['nullable','string'],

            'language' => ['required'],

            'farm_size' => ['nullable','numeric'],

            'farm_size_unit' => ['required'],

            'main_crop' => ['nullable','string'],

            'experience_level' => ['required'],

        ]);

        $user = auth()->user();

        $user->update($request->only([

            'name',

            'email',

            'phone',

            'country',

            'state',

            'lga',

            'language',

            'farm_size',

            'farm_size_unit',

            'main_crop',

            'experience_level',

        ]));

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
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

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
