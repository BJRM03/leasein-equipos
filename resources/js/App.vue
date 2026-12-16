<script setup lang="ts">
import Button from 'primevue/button';
import Message from 'primevue/message';
import Tag from 'primevue/tag';
import { computed, onMounted } from 'vue';
import AlertaValidacion from '@/components/AlertaValidacion.vue';
import FiltroCodigosPegados from '@/components/FiltroCodigosPegados.vue';
import TablaEquipos from '@/components/TablaEquipos.vue';
import { useEquipos } from '@/composables/useEquipos';
import { useFiltroCodigos } from '@/composables/useFiltroCodigos';
import type { EstadoEquipo, FilaEquipo } from '@/types/equipo';
import { contieneAlguno, formatearFecha } from '@/utils/codigos';

const { equipos, cargando, error: errorCarga, cargar } = useEquipos();
const { texto, codigosDetectados, codigosActivos, resultado, validando, error, filtrar, limpiar } = useFiltroCodigos();

/** Equipos que muestra la tabla: si hay códigos pegados, solo los que coinciden por subcadena. */
const filas = computed<FilaEquipo[]>(() =>
    equipos.value
        .filter((equipo) => codigosActivos.value.length === 0 || contieneAlguno(equipo.codigo, codigosActivos.value))
        .map((equipo) => ({ ...equipo, fecha_entrega_texto: formatearFecha(equipo.fecha_entrega) })),
);

/** Cuántos equipos hay en cada estado, sobre el inventario completo. */
const resumen = computed(() => {
    const porEstado = (estado: EstadoEquipo) => equipos.value.filter((equipo) => equipo.estado === estado).length;

    return [
        { etiqueta: 'Equipos', cantidad: equipos.value.length, punto: null },
        { etiqueta: 'Alquilados', cantidad: porEstado('alquilado'), punto: 'bg-marca' },
        { etiqueta: 'Disponibles', cantidad: porEstado('disponible'), punto: 'bg-emerald-600' },
        { etiqueta: 'En mantenimiento', cantidad: porEstado('mantenimiento'), punto: 'bg-amber-500' },
    ];
});

onMounted(cargar);
</script>

<template>
    <div class="min-h-screen bg-fondo text-tinta">
        <header class="bg-tinta text-white">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6">
                <span class="text-[1.375rem] font-bold tracking-tight">
                    Leasein<span class="ml-0.5 inline-block size-1.5 rounded-full bg-marca" aria-hidden="true" />
                </span>
                <span class="text-[0.8125rem] font-medium text-zinc-400">Reto técnico · Parte 1</span>
            </div>
        </header>

        <div class="border-b border-zinc-200 bg-white">
            <div
                class="mx-auto flex max-w-7xl flex-wrap items-end justify-between gap-x-12 gap-y-6 px-4 py-8 sm:px-6"
            >
                <div>
                    <p class="text-xs font-semibold tracking-[0.12em] text-marca-texto uppercase">Inventario</p>
                    <h1 class="mt-2 text-[1.75rem] leading-tight font-semibold tracking-tight">Equipos en alquiler</h1>
                    <p class="mt-2 max-w-xl text-sm text-zinc-600">
                        Filtra cada columna por texto o pega códigos desde Excel para ver cuáles existen.
                    </p>
                </div>

                <dl class="grid grid-cols-2 gap-x-8 gap-y-3 sm:flex sm:flex-wrap" aria-label="Resumen del inventario">
                    <div v-for="dato in resumen" :key="dato.etiqueta">
                        <dt class="flex items-center gap-1.5 text-xs font-medium text-zinc-500">
                            <span v-if="dato.punto" class="size-2 rounded-full" :class="dato.punto" aria-hidden="true" />
                            {{ dato.etiqueta }}
                        </dt>
                        <dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ cargando ? '—' : dato.cantidad }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <main class="mx-auto grid max-w-7xl items-start gap-6 px-4 py-8 sm:px-6 lg:grid-cols-[21rem_minmax(0,1fr)]">
            <aside class="space-y-4 lg:sticky lg:top-6">
                <FiltroCodigosPegados
                    v-model="texto"
                    :cantidad-detectada="codigosDetectados.length"
                    :validando="validando"
                    :filtro-activo="codigosActivos.length > 0"
                    @filtrar="filtrar"
                    @limpiar="limpiar"
                />
                <AlertaValidacion :resultado="resultado" :error="error" :validando="validando" />
            </aside>

            <section class="min-w-0 space-y-3">
                <Message v-if="errorCarga" severity="error" icon="pi pi-times-circle">
                    <div class="flex flex-wrap items-center gap-3">
                        <span>{{ errorCarga }}</span>
                        <Button label="Reintentar" icon="pi pi-refresh" size="small" severity="danger" outlined @click="cargar" />
                    </div>
                </Message>

                <div v-if="codigosActivos.length > 0" class="flex flex-wrap items-center gap-2 text-sm text-zinc-600">
                    <Tag severity="contrast" icon="pi pi-filter">
                        Filtrado por {{ codigosActivos.length }}
                        {{ codigosActivos.length === 1 ? 'código pegado' : 'códigos pegados' }}
                    </Tag>
                    <span>{{ filas.length }} de {{ equipos.length }} equipos coinciden.</span>
                </div>

                <TablaEquipos :equipos="filas" :cargando="cargando" />
            </section>
        </main>
    </div>
</template>
