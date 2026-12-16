<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'dni'      => 'required|string|max:20|unique:users,dni,' . $this->route('user')->id,
            'phone'    => 'nullable|string|max:20',
        ];
    }

    public function messages()
    {
        return [
            'name.required'     => 'Cal informar el nom',
            'lastname.required' => 'Cal informar el llinatge',
            'dni.required'      => 'Cal informar el DNI',
            'dni.unique'        => 'Aquest DNI ja existeix',
        ];
    }
}
