<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class AuthRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required'
        ];
    }


    public function messages()
    {
        return [
            'email.required' => 'Le mail est requis',
            'email.email' => 'Mauvais format du mail',
            'password.required' => 'Mot de passe requis'
        ];
    }
}
