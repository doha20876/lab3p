<?php

namespace App\Service;

use App\Entity\Personne;

class PrinterService
{
    public function display($items)
    {
        foreach ($items as $element) {
            if (!$element instanceof Personne) {
                throw new \InvalidArgumentException("Type invalide");
            }
            echo $element->getLabel() . PHP_EOL;
        }
    }
}