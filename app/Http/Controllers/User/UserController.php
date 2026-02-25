<?php

namespace App\Http\Controllers\User;

use App\Exceptions\BadRequestException;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserUpdateRequest;
use App\Http\Resources\User\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function show(): UserResource
    {
        return new UserResource(Auth::user());
    }

    public function update(UserUpdateRequest $request)
    {
        $user = Auth::user();
        $name = $request->name;
        $old_password = $request->old_password;
        $new_password = $request->new_password;
        if (!is_null($new_password) && !is_null($old_password)) {
            if (Hash::check($old_password, $user->password)) {
                $user->password = Hash::make($new_password);
            } else {
                throw new BadRequestException(__('messages.incorrect-password'));
            }
        }
        if (!is_null($name) && $name !== $user->name) {
            $user->name = $name;
        }
        $user->save();
        return new UserResource($user);
    }
}
