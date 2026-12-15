<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidarEquiposRequest extends FormRequest
{
    public const MAX_CODIGOS = 500;

    public const MAX_LONGITUD_CODIGO = 50;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Los espacios al inicio y al final ya los quita el middleware TrimStrings
     * y los textos vacíos llegan como null (ConvertEmptyStringsToNull).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'codigos' => ['required', 'list', 'min:1', 'max:'.self::MAX_CODIGOS],
            'codigos.*' => ['required', 'string', 'max:'.self::MAX_LONGITUD_CODIGO],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'codigos.required' => 'Envía al menos un código en el campo "codigos".',
            'codigos.list' => 'El campo "codigos" debe ser una lista de códigos.',
            'codigos.min' => 'Envía al menos un código.',
            'codigos.max' => 'Puedes validar como máximo :max códigos a la vez.',
            'codigos.*.required' => 'El código de la posición :position está vacío.',
            'codigos.*.string' => 'El código de la posición :position debe ser texto.',
            'codigos.*.max' => 'El código de la posición :position supera los :max caracteres.',
        ];
    }

    /**
     * Códigos validados, sin repetidos (sin distinguir mayúsculas) y en el orden en que llegaron.
     *
     * @return list<string>
     */
    public function codigos(): array
    {
        /** @var list<string> $codigos */
        $codigos = $this->validated('codigos');

        return collect($codigos)
            ->unique(fn (string $codigo): string => mb_strtolower($codigo))
            ->values()
            ->all();
    }
}
