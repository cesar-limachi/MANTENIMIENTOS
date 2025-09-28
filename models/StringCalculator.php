<?php

class StringCalculator
{
    /**
     * Suma números proporcionados en un string, separados por comas.
     * - Devuelve 0 para un string vacío.
     * - Soporta uno o más números.
     *
     * @param string $numbers Los números a sumar, como un string.
     * @return int La suma de los números.
     */
    public function add(string $numbers): int
    {
        if (empty($numbers)) {
            return 0;
        }

        // La función explode convierte el string en un array, y array_sum
        // suma los valores del array, convirtiéndolos a entero si es necesario.
        return array_sum(explode(',', $numbers));
    }
}
