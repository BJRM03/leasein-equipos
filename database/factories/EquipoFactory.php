<?php

namespace Database\Factories;

use App\Enums\EstadoEquipo;
use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipo>
 */
class EquipoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => strtoupper(fake()->unique()->bothify('EQ-??###')),
            'tipo' => fake()->randomElement(['Laptop', 'Desktop', 'Monitor', 'Tablet', 'Impresora']),
            'cliente' => null,
            'estado' => EstadoEquipo::Disponible,
            'fecha_entrega' => null,
        ];
    }

    /**
     * Equipo entregado a un cliente.
     */
    public function alquilado(): static
    {
        return $this->state(fn (): array => [
            'cliente' => fake()->company(),
            'estado' => EstadoEquipo::Alquilado,
            'fecha_entrega' => fake()->dateTimeBetween('-1 year')->format('Y-m-d'),
        ]);
    }
}
