<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

class RemiseTest extends TestCase
{
    public function testCalculerRemiseDeDixPourcent(): void
    {
        $remise = new Remise();

        $resultat = $remise->calculer(100);

        $this->assertEquals(90, $resultat);
    }

    public function testCalculerRemiseSurUnPrixDecimal(): void
    {
        $remise = new Remise();

        $resultat = $remise->calculer(50);

        $this->assertEquals(45, $resultat);
    }
}
