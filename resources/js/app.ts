import { definePreset } from '@primeuix/themes';
import Aura from '@primeuix/themes/aura';
import 'primeicons/primeicons.css';
import PrimeVue from 'primevue/config';
import { createApp } from 'vue';
import App from './App.vue';

/**
 * Tema con la identidad de Leasein: botones y foco en negro, grises neutros y
 * el naranja de la marca para resaltar (columna ordenada, página actual).
 */
const escalaZinc = Object.fromEntries(
    [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950].map((tono) => [tono, `{zinc.${tono}}`]),
);

const TemaLeasein = definePreset(Aura, {
    semantic: {
        primary: escalaZinc,
        colorScheme: {
            light: {
                surface: { 0: '#ffffff', ...escalaZinc },
                primary: {
                    color: '#141414',
                    contrastColor: '#ffffff',
                    hoverColor: '#2e2e2e',
                    activeColor: '#3f3f46',
                },
                highlight: {
                    background: '#fff1e8',
                    focusBackground: '#ffe2cf',
                    color: '#c24100',
                    focusColor: '#a33700',
                },
            },
        },
    },
});

createApp(App)
    .use(PrimeVue, {
        theme: {
            preset: TemaLeasein,
            // La página siempre se ve en modo claro, aunque el sistema use modo oscuro.
            options: {
                darkModeSelector: '.modo-oscuro',
                cssLayer: { name: 'primevue', order: 'theme, base, primevue, components, utilities' },
            },
        },
        locale: {
            emptyMessage: 'Sin resultados',
            emptySearchMessage: 'Sin resultados',
            searchMessage: '{0} resultados disponibles',
            selectionMessage: '{0} elementos seleccionados',
            aria: {
                firstPageLabel: 'Primera página',
                lastPageLabel: 'Última página',
                nextPageLabel: 'Página siguiente',
                prevPageLabel: 'Página anterior',
                pageLabel: 'Página {page}',
                rowsPerPageLabel: 'Filas por página',
            },
        },
    })
    .mount('#app');
