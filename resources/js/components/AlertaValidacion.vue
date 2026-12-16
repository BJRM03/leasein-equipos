<script setup lang="ts">
import Button from 'primevue/button';
import Message from 'primevue/message';
import { computed, ref } from 'vue';
import type { ResultadoValidacion } from '@/types/equipo';

const props = defineProps<{
    resultado: ResultadoValidacion | null;
    error: string | null;
    validando: boolean;
}>();

const total = computed(() =>
    props.resultado ? props.resultado.encontrados.length + props.resultado.no_encontrados.length : 0,
);

const copiado = ref(false);

async function copiarNoEncontrados(): Promise<void> {
    if (!props.resultado) {
        return;
    }

    try {
        await navigator.clipboard.writeText(props.resultado.no_encontrados.join('\n'));
        copiado.value = true;
        setTimeout(() => (copiado.value = false), 2000);
    } catch {
        // Sin permiso para el portapapeles: el usuario aún puede copiar los códigos a mano.
    }
}
</script>

<template>
    <div aria-live="polite" class="space-y-3">
        <Message v-if="error" severity="error" icon="pi pi-times-circle">{{ error }}</Message>

        <p v-else-if="validando" class="flex items-center gap-2 text-sm text-zinc-500">
            <i class="pi pi-spin pi-spinner" aria-hidden="true" />
            Verificando los códigos con el servidor…
        </p>

        <template v-else-if="resultado">
            <Message
                v-if="resultado.no_encontrados.length > 0"
                severity="warn"
                icon="pi pi-exclamation-triangle"
                :pt="{ content: { class: 'items-start' }, icon: { class: 'mt-0.5' } }"
            >
                <div class="space-y-2">
                    <p class="font-medium">
                        No se encontraron {{ resultado.no_encontrados.length }} de {{ total }}
                        {{ total === 1 ? 'código' : 'códigos' }}:
                    </p>
                    <ul class="flex flex-wrap gap-1.5" aria-label="Códigos no encontrados">
                        <li v-for="codigo in resultado.no_encontrados" :key="codigo">
                            <code class="rounded-md bg-white px-1.5 py-0.5 font-mono text-xs ring-1 ring-amber-300">{{ codigo }}</code>
                        </li>
                    </ul>
                    <Button
                        :label="copiado ? 'Copiados' : 'Copiar no encontrados'"
                        :icon="copiado ? 'pi pi-check' : 'pi pi-copy'"
                        size="small"
                        severity="warn"
                        text
                        class="-ml-2"
                        @click="copiarNoEncontrados"
                    />
                </div>
            </Message>

            <Message v-else severity="success" icon="pi pi-check-circle">
                {{ total === 1 ? 'El código existe' : `Los ${total} códigos existen` }} en la base de datos.
            </Message>
        </template>
    </div>
</template>
