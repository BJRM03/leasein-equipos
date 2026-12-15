import type { Equipo, ResultadoValidacion } from '@/types/equipo';

/** Error de la API con un mensaje listo para mostrar al usuario. */
export class ApiError extends Error {}

interface RespuestaError {
    message?: string;
    errors?: Record<string, string[]>;
}

async function pedir<T>(url: string, init: RequestInit = {}): Promise<T> {
    let respuesta: Response;

    try {
        respuesta = await fetch(url, {
            ...init,
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', ...init.headers },
        });
    } catch {
        throw new ApiError('No se pudo conectar con el servidor. Revisa tu conexión e inténtalo otra vez.');
    }

    if (respuesta.ok) {
        return (await respuesta.json()) as T;
    }

    const cuerpo = (await respuesta.json().catch(() => ({}))) as RespuestaError;
    const primerError = Object.values(cuerpo.errors ?? {})[0]?.[0];

    if (respuesta.status === 429) {
        throw new ApiError('Demasiadas solicitudes seguidas. Espera un minuto e inténtalo otra vez.');
    }

    throw new ApiError(primerError ?? cuerpo.message ?? `El servidor respondió con un error (${respuesta.status}).`);
}

/** GET /api/equipos */
export async function listarEquipos(): Promise<Equipo[]> {
    const respuesta = await pedir<{ data: Equipo[] }>('/api/equipos');

    return respuesta.data;
}

/** POST /api/validar-equipos */
export function validarCodigosEnApi(codigos: string[]): Promise<ResultadoValidacion> {
    return pedir<ResultadoValidacion>('/api/validar-equipos', {
        method: 'POST',
        body: JSON.stringify({ codigos }),
    });
}
