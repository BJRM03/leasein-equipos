<script setup lang="ts">
import { FilterMatchMode } from '@primevue/core/api';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import InputText from 'primevue/inputtext';
import Tag from 'primevue/tag';
import { computed, ref } from 'vue';
import type { EstadoEquipo, FilaEquipo } from '@/types/equipo';

defineProps<{
    equipos: FilaEquipo[];
    cargando: boolean;
}>();

interface Columna {
    campo: keyof FilaEquipo;
    campoFiltro: keyof FilaEquipo;
    titulo: string;
}

const columnas: Columna[] = [
    { campo: 'codigo', campoFiltro: 'codigo', titulo: 'Código' },
    { campo: 'cliente', campoFiltro: 'cliente', titulo: 'Cliente' },
    { campo: 'tipo', campoFiltro: 'tipo', titulo: 'Tipo' },
    { campo: 'estado_label', campoFiltro: 'estado_label', titulo: 'Estado' },
    // Se ordena por la fecha ISO, pero se filtra por el texto que se ve (dd/mm/aaaa).
    { campo: 'fecha_entrega', campoFiltro: 'fecha_entrega_texto', titulo: 'Fecha de Entrega' },
];

/** Un filtro "contiene" (subcadena, sin distinguir mayúsculas) por columna. */
function filtrosVacios() {
    return Object.fromEntries(
        columnas.map((columna) => [columna.campoFiltro, { value: null as string | null, matchMode: FilterMatchMode.CONTAINS }]),
    );
}

const filtros = ref(filtrosVacios());

const hayFiltrosDeColumna = computed(() => Object.values(filtros.value).some((filtro) => filtro.value));

function limpiarFiltros(): void {
    filtros.value = filtrosVacios();
}

const severidadEstado: Record<EstadoEquipo, string> = {
    alquilado: 'info',
    disponible: 'success',
    mantenimiento: 'warn',
    de_baja: 'secondary',
};
</script>

<template>
    <DataTable
        v-model:filters="filtros"
        :value="equipos"
        :loading="cargando"
        data-key="id"
        filter-display="row"
        paginator
        :rows="10"
        :rows-per-page-options="[10, 25, 50]"
        paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown CurrentPageReport"
        current-page-report-template="{first}–{last} de {totalRecords}"
        removable-sort
        striped-rows
        scrollable
        size="small"
        table-style="min-width: 48rem"
        class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
    >
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-medium text-slate-800">Equipos</h2>
                <Button
                    v-if="hayFiltrosDeColumna"
                    label="Quitar filtros de columna"
                    icon="pi pi-filter-slash"
                    size="small"
                    severity="secondary"
                    text
                    @click="limpiarFiltros"
                />
            </div>
        </template>

        <template #empty>
            <p class="py-6 text-center text-slate-500">No hay equipos que coincidan con los filtros.</p>
        </template>

        <Column
            v-for="columna in columnas"
            :key="columna.campo"
            :field="columna.campo"
            :filter-field="columna.campoFiltro"
            :header="columna.titulo"
            :show-filter-menu="false"
            sortable
        >
            <template #body="{ data }: { data: FilaEquipo }">
                <span v-if="columna.campo === 'codigo'" class="font-mono font-medium">{{ data.codigo }}</span>
                <Tag
                    v-else-if="columna.campo === 'estado_label'"
                    :value="data.estado_label"
                    :severity="severidadEstado[data.estado]"
                />
                <span v-else-if="columna.campo === 'fecha_entrega'">{{ data.fecha_entrega_texto || '—' }}</span>
                <span v-else>{{ data[columna.campo] ?? '—' }}</span>
            </template>

            <template #filter="{ filterModel, filterCallback }">
                <InputText
                    v-model="filterModel.value"
                    type="search"
                    size="small"
                    class="w-full min-w-28"
                    :placeholder="columna.campo === 'fecha_entrega' ? 'dd/mm/aaaa' : 'Buscar'"
                    :aria-label="`Filtrar por ${columna.titulo}`"
                    @input="filterCallback()"
                />
            </template>
        </Column>
    </DataTable>
</template>
