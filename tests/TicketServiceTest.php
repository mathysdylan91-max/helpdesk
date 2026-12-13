<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/helpers.php';

use App\Entities\Client;
use App\Exceptions\TicketAlreadyClosedException;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$client = new Client(1, "Alice Martin", "alice@example.com");
$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);


$ticket = $service->createTicket("Ordinateur en panne", "Le poste ne demarre plus.", $client);
check("1. Ticket cree avec le statut ouvert", $ticket->getStatus() === 'ouvert');
check("2. Ticket enregistre dans le repository", $repository->findById($ticket->getId()) === $ticket);


$refuse = false;
try {
    $service->createTicket("   ", "Description", $client);
} catch (InvalidArgumentException $e) {
    $refuse = true;
}
check("3-4. Titre vide refuse", $refuse);


$refuse = false;
try {
    $service->createTicket("Titre", "", $client);
} catch (InvalidArgumentException $e) {
    $refuse = true;
}
check("Description vide refusee", $refuse);


$service->closeTicket($ticket->getId());
check("5-6. Le statut devient ferme", $ticket->getStatus() === 'ferme');


$refuse = false;
try {
    $service->closeTicket($ticket->getId());
} catch (TicketAlreadyClosedException $e) {
    $refuse = true;
}
check("7-8. Seconde fermeture refusee", $refuse);


$signale = false;
try {
    $service->getTicket(999);
} catch (TicketNotFoundException $e) {
    $signale = true;
}
check("9-10. Ticket inexistant signale", $signale);


$service->deleteTicket($ticket->getId());
check("Ticket supprime", $repository->findById($ticket->getId()) === null);

$signale = false;
try {
    $service->deleteTicket(999);
} catch (TicketNotFoundException $e) {
    $signale = true;
}
check("Suppression d'un ticket inexistant signalee", $signale);