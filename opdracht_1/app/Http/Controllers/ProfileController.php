<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Providers\ProfileProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    private ProfileProvider $profileProvider;

    public function __construct(ProfileProvider $profileProvider)
    {
        $this->profileProvider = $profileProvider;
    }

    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', $this->profileProvider->getEditData($request));
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $this->profileProvider->updateProfile($request);

        return Redirect::route('profile.edit');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->profileProvider->deleteAccount($request);

        return Redirect::to('/');
    }
}
