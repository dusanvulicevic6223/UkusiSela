<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'name'    => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email'   => 'required|email|max:100',
            'message'  => 'required|string|min:10|max:1000',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Molimo vas unesite vaše ime.',
            'email.email'  => 'E-mail adresa mora biti u ispravnom formatu.',
            'message.min'   => 'Poruka mora imati bar 10 karaktera.',
        ];
    }
}
