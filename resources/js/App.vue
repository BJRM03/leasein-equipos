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
import type { FilaEquipo } from '@/types/equipo';
import { contieneAlguno, formatearFecha } from '@/utils/codigos';

const { equipos, cargando, error: errorCarga, cargar } = useEquipos();
const { texto, codigosDetectados, codigosActivos, resultado, validando, error, filtrar, limpiar } = useFiltroCodigos();

/** Equipos que muestra la tabla: si hay códigos pegados, solo los que coinciden por subcadena. */
const filas = computed<FilaEquipo[]>(() =>
    equipos.value
        .filter((equipo) => codigosActivos.value.length === 0 || contieneAlguno(equipo.codigo, codigosActivos.value))
        .map((equipo) => ({ ...equipo, fecha_entrega_texto: formatearFecha(equipo.fecha_entrega) })),
);

onMounted(cargar);
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6">
                <p class="text-sm font-medium text-emerald-700">Leasein · Reto técnico</p>
                <h1 class="text-2xl font-semibold tracking-tight">Equipos en alquiler</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Filtra cada columna por texto o pega códigos desde Excel para ver cuáles existen.
                </p>
            </div>
        </header>

        <main class="mx-auto grid max-w-7xl items-start gap-6 px-4 py-6 sm:px-6 lg:grid-cols-[22rem_minmax(0,1fr)]">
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

                <div v-if="codigosActivos.length > 0" class="flex flex-wrap items-center gap-2 text-sm text-slate-600">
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
