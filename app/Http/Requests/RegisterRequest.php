<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    // Hak akses sudah dijaga middleware auth dan role
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // PostgreSQL membedakan huruf besar/kecil, jadi email diseragamkan
        $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'role' => ['required', 'in:'.User::ROLE_MERCHANT.','.User::ROLE_CUSTOMER],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'company_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'max:20'],
        ];
    }
}
