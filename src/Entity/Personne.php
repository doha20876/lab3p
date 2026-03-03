<?php

namespace App\Entity;

use App\Contract\IdentifiableInterface;

abstract class Personne implements IdentifiableInterface
{
    protected $identifier;
    protected $fullname;
    protected $mail;

    public function __construct($identifier, $fullname, $mail)
    {
        $this->setId($identifier);
        $this->setNom($fullname);
        $this->setEmail($mail);
    }

    public function getId()
    {
        return $this->identifier;
    }

    public function setId($value)
    {
        if ($value !== null && $value <= 0) {
            throw new \InvalidArgumentException("Id invalide");
        }
        $this->identifier = $value;
    }

    public function getNom()
    {
        return $this->fullname;
    }

    public function setNom($value)
    {
        $value = trim($value);
        if ($value === '') {
            throw new \InvalidArgumentException("Nom invalide");
        }
        $this->fullname = $value;
    }

    public function getEmail()
    {
        return $this->mail;
    }

    public function setEmail($value)
    {
        $value = trim($value);
        if ($value === '' || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Email invalide");
        }
        $this->mail = $value;
    }

    abstract public function getRole();

    public function getLabel()
    {
        return $this->getRole() . " - " . $this->fullname . " <" . $this->mail . ">";
    }
}