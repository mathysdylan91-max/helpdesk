<?php


require_once __DIR__ . '/User.php';
require_once __DIR__ . '/src/Entity/Client.php';   // en haut, avec les autres require_once
require_once __DIR__ . '/src/Entity/Ticket.php';

$client = new Client(1, "Alice Martin", "alice@example.com");
new Ticket(1, "Ordinateur ne demarre plus", "Le PC ne s'allume plus", "haute", "ouvert", $client);
//                                                                                      

// "extends" = Client herite de tout ce que User possede
class Client extends User
{
    // Redefinition de la methode abstraite de User
    public function getRole(): string
    {
        return 'Client';
    }
}