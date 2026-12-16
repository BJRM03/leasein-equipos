<script setup lang="ts">
import Button from 'primevue/button';
import Textarea from 'primevue/textarea';
import { MAX_CODIGOS } from '@/utils/codigos';

const texto = defineModel<string>({ required: true });

defineProps<{
    cantidadDetectada: number;
    validando: boolean;
    filtroActivo: boolean;
}>();

const emit = defineEmits<{
    filtrar: [];
    limpiar: [];
}>();
</script>

<template>
    <section class="rounded-2xl border border-zinc-200 bg-white p-5">
        <form class="space-y-4" @submit.prevent="emit('filtrar')">
            <div class="space-y-1">
                <label for="codigos-pegados" class="block font-semibold">Códigos pegados</label>
                <p id="codigos-ayuda" class="text-sm text-zinc-500">
                    Pega una columna desde Excel: un código por línea (máx. {{ MAX_CODIGOS }}).
                </p>
            </div>

            <Textarea
                id="codigos-pegados"
                v-model="texto"
                rows="8"
                class="w-full font-mono text-sm"
                placeholder="EQ001&#10;EQ002&#10;EQ999"
                aria-describedby="codigos-ayuda"
                spellcheck="false"
            />

            <p class="text-sm text-zinc-500" aria-live="polite">
                {{ cantidadDetectada }} {{ cantidadDetectada === 1 ? 'código detectado' : 'códigos detectados' }}
            </p>

            <div class="flex flex-wrap gap-2">
                <Button
                    type="submit"
                    label="Filtrar por códigos pegados"
                    icon="pi pi-arrow-right"
                    icon-pos="right"
                    :loading="validando"
                    class="grow"
                />
                <Button
                    v-if="filtroActivo || texto !== ''"
                    type="button"
                    label="Limpiar"
                    icon="pi pi-times"
                    severity="secondary"
                    outlined
                    @click="emit('limpiar')"
                />
            </div>
        </form>
    </section>
</template>
