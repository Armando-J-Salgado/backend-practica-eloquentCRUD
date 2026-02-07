<?php

// ...existing code...
/**
 * StoreUserRequest
 *
 * Validates input for creating a User:
 *  - name: required, string, max:255
 *  - lastname: required, string, max:255
 *  - username: required, string, max:255, unique:users
 *  - email: required, valid email, unique:users
 *  - hiring_date: required date (Y-m-d), not after today
 *  - dui: required, unique:users, format 8 digits + '-' + 1 digit (regex /^\d{8}-\d$/)
 *  - phone_number: required, format '####-####' (regex /^\d{4}-\d{4}$/)
 *  - birth_date: required date (Y-m-d), not after today
 */

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>['required','string','max:255'],
            'lastname'=>['required', 'string', 'max:255'],
            'username'=>['required', 'string', 'max:255','unique:users,username'],
            'email'=>['required', 'email', 'unique:users,email'],
            'hiring_date'=>['required', Rule::date()->beforeOrEqual(today())->format('Y-m-d')],
            'dui'=>['required', 'unique:users,dui', 'string', 'regex:/^\d{8}-\d$/'],
            'phone_number'=>['required', 'string', 'regex:/^\d{4}-\d{4}$/'],
            'birth_date'=>['required', Rule::date()->beforeOrEqual(today())->format('Y-m-d')],
        ];
    }
}
