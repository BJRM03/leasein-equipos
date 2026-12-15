import { ref } from 'vue';
import { ApiError, listarEquipos } from '@/api/equipos';
import type { Equipo } from '@/types/equipo';

/** Carga la lista de equipos desde la API y expone su estado de carga y error. */
export function useEquipos() {
    const equipos = ref<Equipo[]>([]);
    const cargando = ref(false);
    const error = ref<string | null>(null);

    async function cargar(): Promise<void> {
        cargando.value = true;
        error.value = null;

        try {
            equipos.value = await listarEquipos();
        } catch (e) {
            error.value = e instanceof ApiError ? e.message : 'No se pudieron cargar los equipos.';
        } finally {
            cargando.value = false;
        }
    }

    return { equipos, cargando, error, cargar };
}
