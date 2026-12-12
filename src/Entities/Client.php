<?php

namespace App\Entities;

class Client extends User
{
    // On ecrit la methode abstraite de User
    public function getRole(): string
    {
        return 'Client';
    }
}