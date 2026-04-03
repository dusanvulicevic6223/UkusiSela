<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'regex:/^[A-Z][a-z]{2,12}$/'],
            'lastname' => ['required', 'string', 'regex:/^[A-Z][a-z]{2,12}$/'],
            'email' => ['required', 'email', 'max:40', 'unique:users,email'],
            'address'=>['required', 'string', 'regex:/^[\p{L}\d\s\.,\-\/]+$/u'],
            'password' => ['required', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', 'confirmed'],
            ];
    }
    public function messages()
    {
        return [
            // Ime
            'name.required' => 'Ime je obavezno.',
            'name.regex' => 'Ime mora početi velikim slovom i imati između 3 i 13 karaktera.',

            'lastname.required' => 'Prezime je obavezno.',
            'lastname.regex' => 'Prezime mora početi velikim slovom i imati između 3 i 13 karaktera.',

            'email.required' => 'Email adresa je obavezna.',
            'email.email' => 'Unesite validnu email adresu.',
            'email.max' => 'Email ne sme biti duži od 40 karaktera.',
            'email.unique' => 'Ovaj email je već zauzet.',

            'address.required' => 'Adresa je obavezna.',
            'address.regex' => 'Adresa sadrži nedozvoljene karaktere.',

            'password.required' => 'Lozinka je obavezna.',
            'password.regex' => 'Lozinka mora imati najmanje 8 karaktera, jedno veliko slovo, jedno malo slovo, broj i specijalan karakter.',
            'password.confirmed' => 'Lozinke se ne podudaraju.',
        ];
    }
}
