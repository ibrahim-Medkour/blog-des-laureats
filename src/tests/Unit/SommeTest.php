<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class SommeTest extends TestCase
{
    public function test_calculer_somme(): void
    {
        $x = 3;
        $y = 5;

        $somme = $x + $y;

        $this->assertEquals(8, $somme);
    }
}