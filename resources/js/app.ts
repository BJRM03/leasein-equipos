import Aura from '@primeuix/themes/aura';
import 'primeicons/primeicons.css';
import PrimeVue from 'primevue/config';
import { createApp } from 'vue';
import App from './App.vue';

createApp(App)
    .use(PrimeVue, {
        theme: {
            preset: Aura,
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
