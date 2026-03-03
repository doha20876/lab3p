<?php

namespace App\Entity;

use App\Contract\ExportableInterface;

class Enseignant extends Personne implements ExportableInterface
{
    private $position;

    public function __construct($identifier, $fullname, $mail, $position)
    {
        parent::__construct($identifier, $fullname, $mail);
        $this->setGrade($position);
    }

    public function getGrade()
    {
        return $this->position;
    }

    public function setGrade($value)
    {
        $value = trim($value);
        if ($value === '') {
            throw new \InvalidArgumentException("Grade invalide");
        }
        $this->position = $value;
    }

    public function getRole()
    {
        return "Teacher";
    }

    public function toArray()
    {
        return [
            'id' => $this->getId(),
            'role' => $this->getRole(),
            'name' => $this->getNom(),
            'email' => $this->getEmail(),
            'grade' => $this->position
        ];
    }
}