<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\UserUpdateAction;
use App\Enums\Resources\ResourcesAddress;
use App\Enums\Resources\ResourcesCompany;
use App\Enums\Resources\ResourcesContact;
use App\Enums\Resources\ResourcesUser;
use App\Enums\Resources\ResourcesUserSettings;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Address;
use App\Traits\ResponseMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
	
		use ResponseMessage;		 

    public function edit(Request $request): Response
    {
        $user = Auth::user();

        $tabs = ['details', 'contact', 'address', 'settings'];

        return match ($request->query('tab')) {
            $tabs[0] => Inertia::render('Profile/Index', ResourcesUser::tab($tabs[0], $user->only(ResourcesUser::PROFILE->fields()), $tabs)),
            $tabs[1] => Inertia::render('Profile/Contact', ResourcesUser::tab($tabs[1], $user->contact->only(ResourcesContact::BASIC->fields()), $tabs)),
            $tabs[2] => Inertia::render(
                'Profile/Address',
                ResourcesUser::tab(
                    $tabs[2],
                    Address::select(ResourcesAddress::BASIC->fields())->with(['country', 'state', 'city'])->find($user->address->id),
                    $tabs
                )
            ),
            $tabs[3] => Inertia::render(
                'Profile/Settings',
                ResourcesUser::tab($tabs[3], [
                    ...$user->settings->only(ResourcesUserSettings::BASIC->fields()),
                    'available_companies' => $user->companies->map(fn ($company) => $company->only(ResourcesCompany::BASIC->fields())),
                ], $tabs)
            ),
            default => Inertia::render('Profile/Index', ResourcesUser::tab($tabs[0], $user->only(ResourcesUser::PROFILE->fields()), $tabs)),
        };
    }

    public function clientEdit()
    {
        $user = Auth::guard('client')->user();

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
