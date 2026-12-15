<?php

namespace Tests\Feature\Api;

use App\Models\Equipo;
use Database\Seeders\EquipoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListarEquiposTest extends TestCase
{
    use RefreshDatabase;

    public function test_devuelve_todos_los_equipos_ordenados_por_codigo(): void
    {
        Equipo::factory()->create(['codigo' => 'LAP-1001']);
        Equipo::factory()->alquilado()->create(['codigo' => 'EQ002']);
        Equipo::factory()->create(['codigo' => 'EQ001']);

        $this->getJson('/api/equipos')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('data.0.codigo', 'EQ001')
            ->assertJsonPath('data.1.codigo', 'EQ002')
            ->assertJsonPath('data.2.codigo', 'LAP-1001')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'codigo', 'tipo', 'cliente', 'estado', 'estado_label', 'fecha_entrega'],
                ],
            ]);
    }

    public function test_formatea_estado_y_fecha_de_entrega(): void
    {
        Equipo::factory()->alquilado()->create([
            'codigo' => 'EQ001',
            'cliente' => 'Logística Andina SAC',
            'fecha_entrega' => '2026-03-15',
        ]);

        $this->getJson('/api/equipos')
            ->assertOk()
            ->assertJsonPath('data.0.cliente', 'Logística Andina SAC')
            ->assertJsonPath('data.0.estado', 'alquilado')
            ->assertJsonPath('data.0.estado_label', 'Alquilado')
            ->assertJsonPath('data.0.fecha_entrega', '2026-03-15');
    }

    public function test_devuelve_lista_vacia_si_no_hay_equipos(): void
    {
        $this->getJson('/api/equipos')
            ->assertOk()
            ->assertExactJson(['data' => []]);
    }

    public function test_el_seeder_se_puede_ejecutar_dos_veces_sin_duplicar(): void
    {
        $this->seed(EquipoSeeder::class);
        $total = Equipo::query()->count();

        $this->seed(EquipoSeeder::class);

        $this->assertSame($total, Equipo::query()->count());
        $this->assertDatabaseHas('equipos', ['codigo' => 'EQ-A12']);
        $this->assertDatabaseMissing('equipos', ['codigo' => 'EQ999']);
    }
}
