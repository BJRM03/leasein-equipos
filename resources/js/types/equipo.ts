export type EstadoEquipo = 'disponible' | 'alquilado' | 'mantenimiento' | 'de_baja';

/** Un equipo tal como lo devuelve GET /api/equipos. */
export interface Equipo {
    id: number;
    codigo: string;
    tipo: string;
    cliente: string | null;
    estado: EstadoEquipo;
    estado_label: string;
    /** Fecha ISO (AAAA-MM-DD) o null si el equipo no está entregado. */
    fecha_entrega: string | null;
}

/** Fila de la tabla: el equipo más la fecha en el formato que ve el usuario (para filtrarla). */
export interface FilaEquipo extends Equipo {
    fecha_entrega_texto: string;
}

/** Respuesta de POST /api/validar-equipos. */
export interface ResultadoValidacion {
    encontrados: string[];
    no_encontrados: string[];
}
