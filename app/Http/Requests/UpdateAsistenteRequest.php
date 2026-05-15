<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAsistenteRequest extends FormRequest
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
            'evento_id' => ['required', 'exists:eventos,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'dni' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('asistentes')
                    ->ignore($this->asistente)
                    ->where(fn ($query) => $query->where('evento_id', $this->input('evento_id'))),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('asistentes')
                    ->ignore($this->asistente)
                    ->where(fn ($query) => $query->where('evento_id', $this->input('evento_id'))),
            ],
            'telefono' => ['nullable', 'string', 'max:100'],
            'institucion' => ['nullable', 'string', 'max:255'],
            'categoria' => ['nullable', 'string', 'max:255'],
            'estado_pago' => ['required', 'in:pendiente,pagado,exento'],
            'observaciones' => ['nullable', 'string'],
        ];
    }
}
