<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role->canManageUsers() ?? false;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $target = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required', 'email', 'max:160',
                Rule::unique('users', 'email')->ignore($target?->id),
            ],
            'password' => [
                $isUpdate ? 'nullable' : 'required',
                Password::min(12)->mixedCase()->numbers(), 'confirmed',
            ],
            'role' => ['required', Rule::enum(UserRole::class)],
        ];
    }
}
