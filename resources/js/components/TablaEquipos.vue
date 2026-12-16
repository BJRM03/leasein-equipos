<script setup lang="ts">
import { FilterMatchMode } from '@primevue/core/api';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import InputText from 'primevue/inputtext';
import { computed, ref } from 'vue';
import type { EstadoEquipo, FilaEquipo } from '@/types/equipo';

const props = defineProps<{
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

/** Color del punto que acompaña a cada estado. */
const colorEstado: Record<EstadoEquipo, string> = {
    alquilado: 'bg-marca',
    disponible: 'bg-emerald-600',
    mantenimiento: 'bg-amber-500',
    de_baja: 'bg-zinc-400',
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
        row-hover
        scrollable
        size="small"
        table-style="min-width: 48rem"
        class="tabla-equipos overflow-hidden rounded-2xl border border-zinc-200 bg-white"
    >
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-2 py-1">
                <h2 class="font-semibold">
                    Equipos
                    <span class="ml-1 text-sm font-medium text-zinc-500 tabular-nums">{{ props.equipos.length }}</span>
                </h2>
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
            <p class="py-8 text-center text-sm text-zinc-500">No hay equipos que coincidan con los filtros.</p>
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
                <span v-if="columna.campo === 'codigo'" class="font-mono text-[0.8125rem] font-medium">{{ data.codigo }}</span>
                <span v-else-if="columna.campo === 'estado_label'" class="inline-flex items-center gap-2 whitespace-nowrap">
                    <span class="size-2 rounded-full" :class="colorEstado[data.estado]" aria-hidden="true" />
                    {{ data.estado_label }}
                </span>
                <span v-else-if="columna.campo === 'fecha_entrega'" class="tabular-nums">{{ data.fecha_entrega_texto || '—' }}</span>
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
