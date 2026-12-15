<?php

class Remise
{
    public function calculer(float $prix): float
    {
        return $prix * 0.90;
    }
}
