<?php

/**
 * UpdateUserRequest
 *
 * Este FormRequest valida la información enviada para actualizar un usuario existente.
 *
 * Funcionalidades principales:
 * - Permite actualizar solo los campos enviados gracias a la regla `sometimes`.
 * - Valida formatos básicos (string, email, regex, fechas) antes de que lleguen al controlador.
 * - Verifica unicidad de `username`, `email` y `dui` ignorando el usuario actual mediante el ID de la ruta.
 * - Asegura que fechas como `birth_date` y `hiring_date` no sean posteriores a hoy.
 * - Centraliza la validación para mantener el controlador limpio y consistente.
 *
 * Este FormRequest debe usarse en el método de actualización (update) del UserController
 * para garantizar que la data proporcionada sea correcta y segura antes de modificar el registro.
 */

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
            'name'=>['sometimes', 'string','max:255'],
            'lastname'=>['sometimes', 'string', 'max:255'],
            'username'=>['sometimes', 'string', 'max:255','unique:users,username,'.$this->route('id')],
            'email'=>['sometimes', 'email', 'unique:users,email,'.$this->route('id')],
            'hiring_date'=>['sometimes', Rule::date()->beforeOrEqual(today())->format('Y-m-d')],
            'dui'=>['sometimes', 'string', 'regex:/^\d{8}-\d$/', 'unique:users,dui,'.$this->route('id')],
            'phone_number'=>['sometimes', 'string', 'regex:/^\d{4}-\d{4}$/'],
            'birth_date'=>['sometimes', Rule::date()->beforeOrEqual(today())->format('Y-m-d')],
        ];
    }
}
