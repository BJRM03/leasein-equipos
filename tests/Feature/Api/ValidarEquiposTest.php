<?php

namespace Tests\Feature\Api;

use App\Http\Requests\ValidarEquiposRequest;
use App\Models\Equipo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ValidarEquiposTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['EQ001', 'EQ002', 'EQ-A12', 'LAP-1001'] as $codigo) {
            Equipo::factory()->create(['codigo' => $codigo]);
        }
    }

    public function test_responde_con_el_formato_del_enunciado(): void
    {
        $this->postJson('/api/validar-equipos', ['codigos' => ['EQ001', 'EQ002', 'EQ999']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['EQ001', 'EQ002'],
                'no_encontrados' => ['EQ999'],
            ]);
    }

    public function test_encuentra_por_subcadena_sin_distinguir_mayusculas(): void
    {
        $this->postJson('/api/validar-equipos', ['codigos' => ['eq-a', 'A12', '1001', 'MON']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['eq-a', 'A12', '1001'],
                'no_encontrados' => ['MON'],
            ]);
    }

    public function test_quita_espacios_y_codigos_repetidos(): void
    {
        $this->postJson('/api/validar-equipos', ['codigos' => ['  EQ001 ', 'eq001', 'EQ999', 'EQ999']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['EQ001'],
                'no_encontrados' => ['EQ999'],
            ]);
    }

    public function test_los_comodines_de_like_se_buscan_como_texto(): void
    {
        $this->postJson('/api/validar-equipos', ['codigos' => ['EQ_01', 'EQ%', '!']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => [],
                'no_encontrados' => ['EQ_01', 'EQ%', '!'],
            ]);
    }

    public function test_responde_json_aunque_el_cliente_no_lo_pida(): void
    {
        $this->post('/api/validar-equipos', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('codigos');
    }

    /**
     * @param  array<string, mixed>  $body
     */
    #[DataProvider('cuerposInvalidos')]
    public function test_rechaza_cuerpos_invalidos(array $body, string $campoConError): void
    {
        $this->postJson('/api/validar-equipos', $body)
            ->assertUnprocessable()
            ->assertJsonValidationErrors($campoConError);
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: string}>
     */
    public static function cuerposInvalidos(): array
    {
        return [
            'sin el campo codigos' => [[], 'codigos'],
            'lista vacía' => [['codigos' => []], 'codigos'],
            'texto en vez de lista' => [['codigos' => 'EQ001'], 'codigos'],
            'objeto en vez de lista' => [['codigos' => ['a' => 'EQ001']], 'codigos'],
            'código vacío' => [['codigos' => ['EQ001', '   ']], 'codigos.1'],
            'código que no es texto' => [['codigos' => [123]], 'codigos.0'],
            'código demasiado largo' => [['codigos' => [str_repeat('A', 51)]], 'codigos.0'],
        ];
    }

    public function test_rechaza_mas_codigos_que_el_maximo(): void
    {
        $codigos = array_map(fn (int $i): string => "EQ{$i}", range(1, ValidarEquiposRequest::MAX_CODIGOS + 1));

        $this->postJson('/api/validar-equipos', ['codigos' => $codigos])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['codigos' => 'como máximo 500 códigos']);
    }

    public function test_el_mensaje_de_error_indica_la_posicion_del_codigo(): void
    {
        $this->postJson('/api/validar-equipos', ['codigos' => ['EQ001', '']])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['codigos.1' => 'El código de la posición 2 está vacío.']);
    }
}
