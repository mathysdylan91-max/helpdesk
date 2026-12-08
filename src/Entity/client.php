<?php
// User doit etre charge AVANT Client (sinon "extends User" ne trouve rien)
require_once __DIR__ . '/User.php';

// "extends" = Client herite de tout ce que User possede (cours p. 21)
class Client extends User
{
    // Redefinition (override) de la methode abstraite, meme signature (cours p. 27)
    public function getRole(): string
    {
        return 'Client';
    }
}
?>