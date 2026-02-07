<?php

/**
 * IndexUserRequest
 *
 * Validates query parameters for listing users.
 * Optional filters:
 *  - username: (sometimes) string for partial match
 *  - email: (sometimes) string for partial match
 *  - is_trashed: (sometimes, boolean:strict) include soft-deleted records when true
 */

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexUserRequest extends FormRequest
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
            'username'=>['sometimes'],
            'email'=>['sometimes'],
            'is_trashed'=>['sometimes', 'boolean:strict'],
        ];
    }
}
