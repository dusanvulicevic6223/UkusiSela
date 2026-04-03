<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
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
            'name' => 'required|min:3|unique:products,name',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:1',
            'description'=> 'required|min:10',
            'image' => 'required|image|mimes:jpeg,png,jpg,max:2048',
        ];
    }

    public function messages(): array {
        return [
            'name.required' => "Naziv proizvoda je obavezan.",
            "name.unique" => "Naziv je vec u upotrebi."
        ];
    }
}
