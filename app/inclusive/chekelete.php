<?php
declare(strict_types=1);

namespace App\Inclusive;

/**
 * Convierte texto en “chekeletico”:
 *   * Reemplaza combinaciones “c‑” (con y sin acento) por “k‑” o “s‑”.
 *   * Sustituye todas las vocales por su equivalente “e” (con o sin acento).
 *
 * La clase es **estática** y no mantiene estado, por lo que se puede usar
 * directamente sin crear una instancia.
 */
final class Chekelete
{
    /**
     * Reemplazos de combinaciones “c‑”.
     * La clave es la cadena de origen y el valor la cadena de sustitución.
     */
    private const COMB_REPLACEMENTS = [
        // sin acento
        'ca'  => 'ke', 'que' => 'ke', 'qui' => 'ke', 'co' => 'ke', 'cu' => 'ke',
        'ci'  => 'se',
        // con acento
        'cá'  => 'ké', 'qué' => 'ké', 'quí' => 'ké', 'có' => 'ké', 'cú' => 'ké',
        'cí'  => 'sé',
        // con primera mayúscula
        'Ca'  => 'Ke', 'Que' => 'Ke', 'Qui' => 'Ke', 'Co' => 'Ke', 'Cu' => 'Ke',
        'Ci'  => 'Se',
        // con acento y primera mayúscula
        'Cá'  => 'Ké', 'Qué' => 'Ké', 'Quí' => 'Ké', 'Có' => 'Ké', 'Cú' => 'Ké',
        'Cí'  => 'Sé',
    ];

    /**
     * Reemplazos de vocales (con o sin acento).
     * Se usan “e” y “é” según el caso.
     */
    private const VOWEL_REPLACEMENTS = [
        // minúsculas sin acento
        'a' => 'e',  'e' => 'e',  'i' => 'e',  'o' => 'e',  'u' => 'e',
        // minúsculas con acento
        'á' => 'é',  'é' => 'é',  'í' => 'é',  'ó' => 'é',  'ú' => 'é',
        // mayúsculas sin acento
        'A' => 'E',  'E' => 'E',  'I' => 'E',  'O' => 'E',  'U' => 'E',
        // mayúsculas con acento
        'Á' => 'É',  'É' => 'É',  'Í' => 'É',  'Ó' => 'É',  'Ú' => 'É',
    ];

    /**
     * Traduce el texto al “chekeletico”.
     *
     * @param string $text Texto original
     * @return string Texto transformado
     */
    public static function translate(string $text): string
    {
        if ($text === '') {
        return $text;
        }

        // 1. Reemplazar combinaciones “c‑”
        $text = strtr($text, self::COMB_REPLACEMENTS);

        // 2. Reemplazar vocales
        $text = strtr($text, self::VOWEL_REPLACEMENTS);

        return $text;
    }
}
