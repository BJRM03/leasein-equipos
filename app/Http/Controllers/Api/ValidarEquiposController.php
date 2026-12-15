<?php

namespace App\Http\Controllers\Api;

use App\Actions\ValidarCodigosEquipos;
use App\Http\Controllers\Controller;
use App\Http\Requests\ValidarEquiposRequest;
use Illuminate\Http\JsonResponse;

class ValidarEquiposController extends Controller
{
    /**
     * POST /api/validar-equipos: indica qué códigos existen y cuáles no.
     */
    public function __invoke(ValidarEquiposRequest $request, ValidarCodigosEquipos $validarCodigos): JsonResponse
    {
        return response()->json($validarCodigos->handle($request->codigos()));
    }
}
