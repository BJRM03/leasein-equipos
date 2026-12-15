<?php

namespace App\Http\Resources;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Equipo
 */
class EquipoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo,
            'tipo' => $this->tipo,
            'cliente' => $this->cliente,
            'estado' => $this->estado->value,
            'estado_label' => $this->estado->label(),
            'fecha_entrega' => $this->fecha_entrega?->toDateString(),
        ];
    }
}
