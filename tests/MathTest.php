<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Math;

class MathTest extends TestCase
{
    public function testAddition(): void
    {
        // On instancie la classe Math
        $math = new Math();
        // On vérifie que le résultat est bien égal à 5
        $this->assertEquals(5, $math->addition(2, 3));
    }
}
