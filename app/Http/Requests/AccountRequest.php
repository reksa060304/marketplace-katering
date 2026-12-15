<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        // Data usaha merchant diubah di halaman Profil Katering
        if ($this->user()->isCustomer()) {
            $rules['company_name'] = ['required', 'string', 'max:255'];
            $rules['address'] = ['required', 'string', 'max:1000'];
            $rules['phone'] = ['required', 'string', 'max:20'];
        }

        return $rules;
    }
}