<?php


require_once __DIR__ . '/User.php';
require_once __DIR__ . '/src/Entity/Client.php';   
require_once __DIR__ . '/src/Entity/Ticket.php';

$client = new Client(1, "Alice Martin", "alice@example.com");
new Ticket(1, "Ordinateur ne demarre plus", "Le PC ne s'allume plus", "haute", "ouvert", $client);

class Client extends User
{
    public function getRole(): string
    {
        return 'Client';
    }
}