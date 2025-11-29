<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnglishHourRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
              return [
            'tipo' => 'required|in:ouvida,lida,escrita',
            'horas' => 'required|numeric|min:0.01|max:999.99',
            'data_estudo' => 'required|date',
            'descricao' => 'nullable|string|max:255',
        ];
    }
}
