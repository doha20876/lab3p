<?php

namespace App\Entity;

use App\Contract\ExportableInterface;

class Etudiant extends Personne implements ExportableInterface
{
    private $section;

    public function __construct($identifier, $fullname, $mail, Filiere $section)
    {
        parent::__construct($identifier, $fullname, $mail);
        $this->setFiliere($section);
    }

    public function getFiliere()
    {
        return $this->section;
    }

    public function setFiliere(Filiere $section)
    {
        $this->section = $section;
    }

    public function getRole()
    {
        return "Student";
    }

    public function toArray()
    {
        return [
            'id' => $this->getId(),
            'role' => $this->getRole(),
            'name' => $this->getNom(),
            'email' => $this->getEmail(),
            'filiere' => [
                'id' => $this->section->getId(),
                'label' => $this->section->getLibelle()
            ]
        ];
    }
}