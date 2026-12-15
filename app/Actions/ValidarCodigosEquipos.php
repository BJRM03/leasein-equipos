<?php

namespace App\Actions;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Separa los códigos pegados en "encontrados" y "no encontrados".
 *
 * Un código se considera encontrado cuando aparece dentro del código de algún
 * equipo (coincidencia por subcadena, sin distinguir mayúsculas). Es la misma
 * regla que usa la tabla del frontend, así la alerta y la tabla nunca se contradicen.
 */
class ValidarCodigosEquipos
{
    /**
     * @param  list<string>  $codigos
     * @return array{encontrados: list<string>, no_encontrados: list<string>}
     */
    public function handle(array $codigos): array
    {
        $codigosEnBd = $this->codigosQueCoinciden($codigos);

        [$encontrados, $noEncontrados] = collect($codigos)->partition(
            fn (string $codigo): bool => $codigosEnBd->contains(
                fn (string $enBd): bool => str_contains(mb_strtolower($enBd), mb_strtolower($codigo)),
            ),
        );

        return [
            'encontrados' => $encontrados->values()->all(),
            'no_encontrados' => $noEncontrados->values()->all(),
        ];
    }

    /**
     * Una sola consulta que trae solo los códigos de equipos que contienen
     * alguno de los códigos pegados.
     *
     * @param  list<string>  $codigos
     * @return Collection<int, string>
     */
    private function codigosQueCoinciden(array $codigos): Collection
    {
        if ($codigos === []) {
            return collect();
        }

        return Equipo::query()
            ->where(function (Builder $query) use ($codigos): void {
                foreach ($codigos as $codigo) {
                    $query->orWhereRaw(
                        "LOWER(codigo) LIKE ? ESCAPE '!'",
                        ['%'.self::escaparLike(mb_strtolower($codigo)).'%'],
                    );
                }
            })
            ->pluck('codigo');
    }

    /**
     * Escapa los comodines de LIKE para que "%" y "_" se busquen como texto literal.
     */
    private static function escaparLike(string $valor): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $valor);
    }
}
