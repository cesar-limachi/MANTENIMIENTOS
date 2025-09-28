<?php
use PHPUnit\Framework\TestCase;

require_once 'models/StringCalculator.php';

class StringCalculatorTest extends TestCase
{
    /**
     * Prueba que el método add devuelve 0 cuando se le pasa un string vacío.
     * Iteración 1.
     */
    public function test_add_givenEmptyString_returnsZero()
    {
        $calculator = new StringCalculator();
        $this->assertEquals(0, $calculator->add(""));
    }

    /**
     * Prueba que el método add devuelve el número correcto para un solo número.
     * Iteración 2.
     */
    public function test_add_givenSingleNumber_returnsThatNumber()
    {
        $calculator = new StringCalculator();
        $this->assertEquals(5, $calculator->add("5"));
    }

    /**
     * Prueba que el método add devuelve la suma de dos números separados por coma.
     * Iteración 3.
     */
    public function test_add_givenTwoNumbers_returnsTheirSum()
    {
        $calculator = new StringCalculator();
        $this->assertEquals(6, $calculator->add("1,5"));
        $this->assertEquals(10, $calculator->add("7,3"));
    }
}
