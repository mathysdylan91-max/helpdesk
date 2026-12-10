<?php

// User doit etre charge AVANT Client
require_once __DIR__ . '/User.php';

// "extends" = Client herite de tout ce que User possede
class Client extends User
{
    // On ecrit la methode abstraite de User
    public function getRole(): string
    {
        return 'Client';
    }
}