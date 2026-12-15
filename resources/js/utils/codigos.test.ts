import { describe, expect, it } from 'vitest';
import { contieneAlguno, formatearFecha, MAX_CODIGOS, parsearCodigos, validarCodigos } from './codigos';

describe('parsearCodigos', () => {
    it('separa un código por línea, como al pegar una columna de Excel', () => {
        expect(parsearCodigos('EQ001\r\nEQ002\nEQ999')).toEqual(['EQ001', 'EQ002', 'EQ999']);
    });

    it('quita espacios, líneas vacías y repetidos sin distinguir mayúsculas', () => {
        expect(parsearCodigos('  EQ001 \n\n eq001\nEQ002\n\n')).toEqual(['EQ001', 'EQ002']);
    });

    it('acepta también tabulaciones, comas y punto y coma', () => {
        expect(parsearCodigos('EQ001\tEQ002,EQ003;EQ004')).toEqual(['EQ001', 'EQ002', 'EQ003', 'EQ004']);
    });

    it('devuelve una lista vacía si no hay códigos', () => {
        expect(parsearCodigos(' \n\t\n ')).toEqual([]);
    });
});

describe('validarCodigos', () => {
    it('acepta una lista correcta', () => {
        expect(validarCodigos(['EQ001'])).toBeNull();
    });

    it('pide al menos un código', () => {
        expect(validarCodigos([])).toContain('al menos un código');
    });

    it(`rechaza más de ${MAX_CODIGOS} códigos`, () => {
        const codigos = Array.from({ length: MAX_CODIGOS + 1 }, (_, i) => `EQ${i}`);

        expect(validarCodigos(codigos)).toContain(`como máximo ${MAX_CODIGOS}`);
    });

    it('rechaza códigos de más de 50 caracteres', () => {
        expect(validarCodigos(['A'.repeat(51)])).toContain('50 caracteres');
    });
});

describe('contieneAlguno', () => {
    it('coincide por subcadena sin distinguir mayúsculas', () => {
        expect(contieneAlguno('EQ001', ['eq'])).toBe(true);
        expect(contieneAlguno('EQ-A12', ['EQ'])).toBe(true);
        expect(contieneAlguno('EQ-A12', ['a12'])).toBe(true);
    });

    it('no coincide si ningún código está contenido', () => {
        expect(contieneAlguno('LAP-1001', ['EQ', 'MON'])).toBe(false);
    });
});

describe('formatearFecha', () => {
    it('convierte la fecha ISO a dd/mm/aaaa', () => {
        expect(formatearFecha('2026-03-05')).toBe('05/03/2026');
    });

    it('devuelve texto vacío si no hay fecha', () => {
        expect(formatearFecha(null)).toBe('');
    });
});
