import { computed, ref } from 'vue';
import { ApiError, validarCodigosEnApi } from '@/api/equipos';
import type { ResultadoValidacion } from '@/types/equipo';
import { parsearCodigos, validarCodigos } from '@/utils/codigos';

/**
 * Estado del filtro por códigos pegados:
 * - la tabla se filtra en el navegador con los códigos activos (respuesta inmediata);
 * - la alerta de no encontrados viene de POST /api/validar-equipos.
 */
export function useFiltroCodigos() {
    const texto = ref('');
    const codigosActivos = ref<string[]>([]);
    const resultado = ref<ResultadoValidacion | null>(null);
    const validando = ref(false);
    const error = ref<string | null>(null);

    const codigosDetectados = computed(() => parsearCodigos(texto.value));

    // Si se pulsa "Filtrar" dos veces seguidas, solo cuenta la última respuesta.
    let ultimaSolicitud = 0;

    async function filtrar(): Promise<void> {
        const codigos = codigosDetectados.value;
        const mensaje = validarCodigos(codigos);

        error.value = mensaje;

        if (mensaje !== null) {
            return;
        }

        const solicitud = ++ultimaSolicitud;

        codigosActivos.value = codigos;
        resultado.value = null;
        validando.value = true;

        try {
            const respuesta = await validarCodigosEnApi(codigos);

            if (solicitud === ultimaSolicitud) {
                resultado.value = respuesta;
            }
        } catch (e) {
            if (solicitud === ultimaSolicitud) {
                error.value = e instanceof ApiError ? e.message : 'Ocurrió un error inesperado al verificar los códigos.';
            }
        } finally {
            if (solicitud === ultimaSolicitud) {
                validando.value = false;
            }
        }
    }

    function limpiar(): void {
        ultimaSolicitud++;
        texto.value = '';
        codigosActivos.value = [];
        resultado.value = null;
        validando.value = false;
        error.value = null;
    }

    return { texto, codigosDetectados, codigosActivos, resultado, validando, error, filtrar, limpiar };
}
