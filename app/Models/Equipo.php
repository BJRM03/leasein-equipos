<?php

namespace App\Models;

use App\Enums\EstadoEquipo;
use Carbon\CarbonImmutable;
use Database\Factories\EquipoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $codigo
 * @property string $tipo
 * @property string|null $cliente
 * @property EstadoEquipo $estado
 * @property CarbonImmutable|null $fecha_entrega
 */
#[Table('equipos')]
#[Fillable(['codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega'])]
class Equipo extends Model
{
    /** @use HasFactory<EquipoFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'estado' => 'disponible',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estado' => EstadoEquipo::class,
            'fecha_entrega' => 'immutable_date',
        ];
    }
}
