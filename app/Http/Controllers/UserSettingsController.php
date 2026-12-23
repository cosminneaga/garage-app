<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserSettingsRequest;
use App\Models\User;
use App\Models\UserSetting;
use App\Traits\ResponseMessage;

class UserSettingsController extends Controller
{
    use ResponseMessage;

    public function update(UpdateUserSettingsRequest $request, User $user)
    {
        UserSetting::where('user_id', $user->id)
            ->update($request->safe()->all());

        return back()->with(self::flashMessage(
            'success',
            'Profile updated',
            'Your profile has been updated successfully',
        ));
    }
}
