<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/operacions.php';

class OperacionsTest extends TestCase
{
    private $operacio_test;

    protected function setUp(): void
    {
        // Asume que la clase se llama "operacions" y está en operacions.php
        $this->operacio_test = new operacions();
    }

    protected function tearDown(): void
    {
        $this->operacio_test = null;
    }

    // TESTS RESTA
    public function testResta(): void
    {
        // operand1 = 0, operand2 = 0 -> espera 0
        $this->assertEquals(0, $this->operacio_test->resta(0, 0));

        // operand1 = 1, operand2 = 4 -> espera -3 (1 - 4 = -3)
        $this->assertEquals(-3, $this->operacio_test->resta(1, 4));

        // operand1 = 5, operand2 = 2 -> espera 3
        $this->assertEquals(3, $this->operacio_test->resta(5, 2));
    }

    // TESTS MULTIPLICACIÓN
    public function testMultiplicacio(): void
    {
        // operand1 = 0, operand2 = 0 -> espera 0
        $this->assertEquals(0, $this->operacio_test->multiplica(0, 0));

        // operand1 = 2, operand2 = 4 -> espera 8
        $this->assertEquals(8, $this->operacio_test->multiplica(2, 4));

        // operand1 = 5, operand2 = -2 -> espera -10
        $this->assertEquals(-10, $this->operacio_test->multiplica(5, -2));

        // operand1 = -2, operand2 = -3 -> espera 6
        $this->assertEquals(6, $this->operacio_test->multiplica(-2, -3));
    }

    // TESTS DIVISIÓN
    public function testDivisio(): void
    {
        // operand1 = 8, operand2 = 2 -> espera 4
        $this->assertEquals(4, $this->operacio_test->divideix(8, 2));

        // operand1 = 6, operand2 = -2 -> espera -3
        $this->assertEquals(-3, $this->operacio_test->divideix(6, -2));

        // operand1 = -12, operand2 = -4 -> espera 3
        $this->assertEquals(3, $this->operacio_test->divideix(-12, -4));
    }

    // TESTS POTENCIACIÓN
    public function testPotencia(): void
    {
        // operand1 = 2, operand2 = 3 -> 8
        $this->assertEquals(8, $this->operacio_test->potencia(2, 3));

        // operand1 = 2, operand2 = -1 -> 0.5 (usar delta)
        $this->assertEqualsWithDelta(0.5, $this->operacio_test->potencia(2, -1), 0.00001);

        // operand1 = -4, operand2 = -2 -> 0.0625 (1/16)
        $this->assertEqualsWithDelta(0.0625, $this->operacio_test->potencia(-4, -2), 0.00001);
    }
}

