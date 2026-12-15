import { defineConfig } from 'vitest/config';

// Configuración propia para Vitest: no carga el plugin de Laravel (que no se
// ejecuta en CI) porque los tests solo cubren lógica en TypeScript.
export default defineConfig({
    test: {
        include: ['resources/js/**/*.test.ts'],
        environment: 'node',
    },
});
