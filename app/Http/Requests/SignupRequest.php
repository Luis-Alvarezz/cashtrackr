<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Override;

class SignupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the alert messages traslate to spanish 
     * @return array 
     */
    public function messages(): array
    {
        return [
            // * Configurar alertas por campo, mapeo nombre campo con tipo de error.
            'name.required' => 'El nombre es obligatorio',
            'email.required' => 'E-mail es obligatorio',
            'email.email' => 'E-mail no válido',
            'email.unique' => 'Este correo, ya está registrado',
            'password.required' => 'La Contraseña es obligatoria',
            'password.confirmed' => 'Las Contraseñas no coinciden',
            'password.min' => 'La Contraseña debe tener al menos :min caracteres',
            'password.letters' => 'La Contraseña debe tener al menos 1 letra',
            'password.mixed' => 'La Contraseña debe tener al menos 1 letra mayúscula y 1 letra en Myúscula',
            'password.symbols' => 'La Contraseña debe tener al menos 1 caracter especial (^@_-.)',
            'password.numbers' => 'La Contraseña debe tener al menos 1 número',
            'password.uncompromised' => 'La Contraseña ha aparecido en filtraciones de datos. Elige una más segura',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', 
                Password::min(4)
                    ->letters()
                    // ->mixedCase()
                    // ->symbols()
                    // ->numbers()q
                    // ->uncompromised() // * Contraseña en brecha de seguridad (admin, 1995, 2020)
                ],
        ];
    }
}
