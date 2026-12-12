<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/helpers.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$client = new Client(1, "Alice Martin", "alice@example.com");
$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));


$controller->create("Ecran noir", "Plus d'image", $client);
$controller->create("Probleme de messagerie", "Mails bloques", $client);


check("1-2. La liste contient 2 tickets", count($controller->index()) === 2);


$resultat = $controller->show(1);
check("3. Detail d'un ticket existant", $resultat['success'] === true && $resultat['ticket']->getId() === 1);


$resultat = $controller->show(999);
check("4. Detail inexistant : erreur signalee", $resultat['success'] === false && isset($resultat['error']));


$resultat = $controller->create("Nouveau ticket", "Description", $client);
check("5. Creation depuis le controleur", $resultat['success'] === true);


$resultat = $controller->close(1);
check("6. Fermeture depuis le controleur", $resultat['success'] === true && $resultat['ticket']->getStatus() === 'ferme');


$resultat = $controller->close(1);
check("7. Seconde fermeture refusee (regle du service)", $resultat['success'] === false);

$resultat = $controller->create("   ", "Description", $client);
check("7. Titre vide refuse (regle du service)", $resultat['success'] === false);
