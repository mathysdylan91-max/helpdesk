<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/helpers.php';     

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$client = new Client(1, "Alice Martin", "alice@example.com");
$repository = new InMemoryTicketRepository();


$t1 = $repository->save(new Ticket(null, "Ordinateur ne demarre plus", "Ecran noir", "haute", "ouvert", $client));
check("1. Le repository a donne l'id 1", $t1->getId() === 1);
check("2. Le ticket 1 est retrouvable", $repository->findById(1) === $t1);


$t2 = $repository->save(new Ticket(null, "Probleme de connexion reseau", "Wi-Fi coupe", "normale", "ouvert", $client));
$t3 = $repository->save(new Ticket(null, "Installation d'un logiciel", "Demande", "basse", "en_cours", $client));
check("3. Les ids sont 2 et 3", $t2->getId() === 2 && $t3->getId() === 3);
check("4. findAll rend 3 tickets", count($repository->findAll()) === 3);


check("5. findById(999) rend null", $repository->findById(999) === null);


check("6. delete(2) rend true", $repository->delete(2) === true);
check("7. Le ticket 2 a disparu", $repository->findById(2) === null);
check("7. Il reste 2 tickets", count($repository->findAll()) === 2);


check("8. delete(2) une 2e fois rend false", $repository->delete(2) === false);