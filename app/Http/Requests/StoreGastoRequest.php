<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreGastoRequest extends FormRequest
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
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string', 'max:255'],
            'forma_de_pago' => ['required', 'in:efectivo,credito,debito'],
            'monto' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:99999999.99'],
            'categorias' => ['required', 'array', 'min:1'],
            'categorias.*' => ['integer', 'distinct', 'exists:categorias,id'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.required'         => 'La fecha del gasto es obligatoria.',
            'fecha.date'             => 'La fecha no tiene un formato válido.',
            'descripcion.required'   => 'La descripción es obligatoria.',
            'descripcion.string'     => 'La descripción debe ser texto.',
            'descripcion.max'        => 'La descripción no debe superar los 255 caracteres.',
            'forma_de_pago.required' => 'Selecciona una forma de pago.',
            'forma_de_pago.in'       => 'La forma de pago debe ser efectivo, crédito o débito.',
            'monto.required'         => 'El monto es obligatorio.',
            'monto.numeric'          => 'El monto debe ser un número válido.',
            'monto.gt'               => 'El monto debe ser mayor a 0.',
            'monto.decimal'          => 'El monto solo puede tener hasta 2 decimales.',
            'categorias.required'    => 'Selecciona al menos una categoría.',
            'categorias.array'       => 'Las categorías deben enviarse como lista.',
            'categorias.*.integer'   => 'Cada categoría debe ser un número entero.',
            'categorias.*.exists'    => 'La categoría seleccionada no existe.',
            'imagen.file'            => 'La imagen debe ser un archivo válido.',
            'imagen.mimes'           => 'La imagen debe ser JPEG, PNG, JPG o GIF.',
            'imagen.max'              => 'La imagen no debe superar los 10 MB.',
        ];
    }
}
