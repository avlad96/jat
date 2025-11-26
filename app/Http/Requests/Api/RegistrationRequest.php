<?php

namespace App\Http\Requests\Api;

use App\Enums\Gender;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email:dns', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'max:255', 'confirmed'],
            'gender' => ['required', Rule::enum(Gender::class)],
        ];
    }
}
