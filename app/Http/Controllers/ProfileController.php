<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\UserUpdateAction;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::guard('web')->user() ?? Auth::guard('client')->user();

        if (($user !== null ? $user::class : self::class) === Client::class) {
            return match (request()->query('tab')) {
                'statistics' => view('pages.client.portal.profile.statistics', ['user' => $user]),
                'contacts' => view('pages.client.portal.profile.contacts', ['user' => $user]),
                'addresses' => view('pages.client.portal.profile.addresses', [
                    'user' => $user,
                    'countries' => [],
                ]),
                'settings' => view('pages.client.portal.profile.settings', ['user' => $user]),
                default => Inertia::render('Profile/Index'),
            };
        }

        return match (request()->query('tab')) {
            'statistics' => view('pages.user.profile.statistics', ['user' => $user]),
            'contacts' => view('pages.user.profile.contacts', ['user' => $user]),
            'addresses' => view('pages.user.profile.addresses', [
                'user' => $user,
                'countries' => [],
            ]),
            'settings' => view('pages.user.profile.settings', ['user' => $user]),
            default => Inertia::render('Profile/Index'),
        };
    }

    public function update(
        UpdateProfileRequest $request,
        UserUpdateAction $action
    ): RedirectResponse {
        $user = Auth::guard('web')->user() ?? Auth::guard('client')->user();
        $action->handle($request->safe()->all(), $user);

        return back()
            ->with(self::flashMessage(
                'success',
                'Profile updated',
                'Your profile has been updated successfully',
            ));
    }
}
