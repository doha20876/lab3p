<?php

namespace App\Entity;

class Filiere
{
    private $fid;
    private $title;

    public function __construct($fid, $title)
    {
        $this->fid = $fid;
        $this->title = $title;
    }

    public function getId()
    {
        return $this->fid;
    }

    public function getLibelle()
    {
        return $this->title;
    }
}