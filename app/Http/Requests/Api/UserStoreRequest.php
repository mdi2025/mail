<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rules\Password;

class UserStoreRequest extends BaseApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:users'],
            'email_id' => ['nullable', 'exists:emails,id'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }
}
