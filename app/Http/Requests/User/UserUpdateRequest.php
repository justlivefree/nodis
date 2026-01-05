<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['string', 'min:5', 'max:50'],
            'old_password' => ['string', 'min:1', 'max:255'],
            'new_password' => ['string', 'min:1', 'max:255']
        ];
    }
}
