<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipoResource;
use App\Models\Equipo;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EquipoController extends Controller
{
    /**
     * GET /api/equipos: todos los equipos, ordenados por código.
     */
    public function index(): AnonymousResourceCollection
    {
        return EquipoResource::collection(
            Equipo::query()->orderBy('codigo')->get(),
        );
    }
}
