<?php

namespace Database\Seeders;

use App\Enums\EstadoEquipo;
use App\Models\Equipo;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/**
 * Datos de ejemplo fijos (no aleatorios) para que los ejemplos del README
 * siempre funcionen igual. Se puede ejecutar varias veces: actualiza por código.
 */
class EquipoSeeder extends Seeder
{
    private const TIPOS = ['Laptop', 'Laptop', 'Desktop', 'Monitor', 'Laptop', 'Tablet'];

    private const CLIENTES = [
        'Logística Andina SAC',
        'Agroexport Norte SAC',
        'Constructora Horizonte SAC',
        'Estudio Contable Ríos',
        'EduTech Perú SAC',
        'Consultora Atlas SAC',
        'Retail Vega SAC',
        'Fintech Nova SAC',
    ];

    public function run(): void
    {
        Equipo::query()->upsert(
            $this->equipos(),
            uniqueBy: ['codigo'],
            update: ['tipo', 'cliente', 'estado', 'fecha_entrega'],
        );
    }

    /**
     * @return list<array{codigo: string, tipo: string, cliente: string|null, estado: string, fecha_entrega: string|null}>
     */
    private function equipos(): array
    {
        $equipos = [];

        // EQ001 ... EQ030: la mayoría alquilados, algunos disponibles o en mantenimiento.
        for ($i = 1; $i <= 30; $i++) {
            $estado = match (true) {
                $i % 7 === 0 => EstadoEquipo::EnMantenimiento,
                $i % 5 === 0 => EstadoEquipo::Disponible,
                $i === 29 => EstadoEquipo::DeBaja,
                default => EstadoEquipo::Alquilado,
            };

            $equipos[] = $this->equipo(sprintf('EQ%03d', $i), self::TIPOS[$i % count(self::TIPOS)], $estado, $i);
        }

        // Códigos con otros formatos, como los que llegan desde Excel.
        $otros = [
            ['EQ-A10', 'Laptop', EstadoEquipo::Alquilado],
            ['EQ-A11', 'Laptop', EstadoEquipo::Alquilado],
            ['EQ-A12', 'Monitor', EstadoEquipo::Alquilado],
            ['EQ-A13', 'Desktop', EstadoEquipo::Disponible],
            ['EQ-B20', 'Tablet', EstadoEquipo::Alquilado],
            ['EQ-B21', 'Tablet', EstadoEquipo::EnMantenimiento],
            ['LAP-1001', 'Laptop', EstadoEquipo::Alquilado],
            ['LAP-1002', 'Laptop', EstadoEquipo::Alquilado],
            ['LAP-1003', 'Laptop', EstadoEquipo::Disponible],
            ['MON-2001', 'Monitor', EstadoEquipo::Alquilado],
            ['MON-2002', 'Monitor', EstadoEquipo::DeBaja],
            ['IMP-3001', 'Impresora', EstadoEquipo::Alquilado],
            ['PRY-4001', 'Proyector', EstadoEquipo::Disponible],
        ];

        foreach ($otros as $n => [$codigo, $tipo, $estado]) {
            $equipos[] = $this->equipo($codigo, $tipo, $estado, 31 + $n);
        }

        return $equipos;
    }

    /**
     * Solo los equipos alquilados tienen cliente y fecha de entrega.
     *
     * @return array{codigo: string, tipo: string, cliente: string|null, estado: string, fecha_entrega: string|null}
     */
    private function equipo(string $codigo, string $tipo, EstadoEquipo $estado, int $n): array
    {
        $alquilado = $estado === EstadoEquipo::Alquilado;

        return [
            'codigo' => $codigo,
            'tipo' => $tipo,
            'cliente' => $alquilado ? self::CLIENTES[$n % count(self::CLIENTES)] : null,
            'estado' => $estado->value,
            'fecha_entrega' => $alquilado ? CarbonImmutable::create(2025, 6, 2)->addDays($n * 12)->toDateString() : null,
        ];
    }
}
