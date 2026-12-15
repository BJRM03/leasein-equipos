/** Mismos límites que valida el backend (ValidarEquiposRequest). */
export const MAX_CODIGOS = 500;
export const MAX_LONGITUD_CODIGO = 50;

/**
 * Convierte el texto pegado (normalmente una columna de Excel) en una lista de códigos.
 * Acepta saltos de línea y también tabulaciones, comas o punto y coma, por si se pega
 * una fila. Quita espacios, líneas vacías y repetidos (sin distinguir mayúsculas).
 */
export function parsearCodigos(texto: string): string[] {
    const vistos = new Set<string>();

    return texto
        .split(/[\r\n\t,;]+/)
        .map((codigo) => codigo.trim())
        .filter((codigo) => {
            const clave = codigo.toLowerCase();

            if (codigo === '' || vistos.has(clave)) {
                return false;
            }

            vistos.add(clave);

            return true;
        });
}

/** Devuelve el mensaje de error de la lista de códigos, o null si es válida. */
export function validarCodigos(codigos: string[]): string | null {
    if (codigos.length === 0) {
        return 'Pega al menos un código (uno por línea).';
    }

    if (codigos.length > MAX_CODIGOS) {
        return `Puedes filtrar como máximo ${MAX_CODIGOS} códigos a la vez (pegaste ${codigos.length}).`;
    }

    const largo = codigos.find((codigo) => codigo.length > MAX_LONGITUD_CODIGO);

    if (largo !== undefined) {
        return `El código "${largo.slice(0, 20)}…" supera los ${MAX_LONGITUD_CODIGO} caracteres.`;
    }

    return null;
}

/** true si el código del equipo contiene alguno de los códigos buscados (sin distinguir mayúsculas). */
export function contieneAlguno(codigoEquipo: string, buscados: string[]): boolean {
    const codigo = codigoEquipo.toLowerCase();

    return buscados.some((buscado) => codigo.includes(buscado.toLowerCase()));
}

/** "2026-03-15" → "15/03/2026". Se parte el texto para no depender de la zona horaria. */
export function formatearFecha(fechaIso: string | null): string {
    if (fechaIso === null) {
        return '';
    }

    const [anio, mes, dia] = fechaIso.split('-');

    return `${dia}/${mes}/${anio}`;
}
