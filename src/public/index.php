<?php



require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;


function afficherListe(array $tickets): void
{
    foreach ($tickets as $ticket) {
        echo "  #" . $ticket->getId() . " | " . $ticket->getTitle()
            . " | " . $ticket->getStatus() . PHP_EOL;
    }
}


$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);


$demandeur = new Client(1, "Alice Martin", "alice@example.com");
echo "1. Demandeur : " . $demandeur->getDisplayName() . PHP_EOL . PHP_EOL;


$controller->create("Ecran noir au demarrage", "L'ecran reste noir au demarrage.", $demandeur);
$controller->create("Probleme de messagerie", "Impossible d'envoyer des mails.", $demandeur);
echo "2-3. Deux tickets crees" . PHP_EOL . PHP_EOL;


echo "4. Liste des tickets :" . PHP_EOL;
afficherListe($controller->index());
echo PHP_EOL;


$resultat = $controller->show(1);
echo "5. Consultation du ticket 1 : " . $resultat['ticket']->getTitle() . PHP_EOL . PHP_EOL;


$controller->close(1);
echo "6. Ticket 1 ferme" . PHP_EOL . PHP_EOL;


echo "7. Liste apres fermeture :" . PHP_EOL;
afficherListe($controller->index());
echo PHP_EOL;


$resultat = $controller->show(1);
echo "8. Le ticket 1 est ferme ? "
    . ($resultat['ticket']->getStatus() === 'ferme' ? "OUI" : "NON") . PHP_EOL . PHP_EOL;


$resultat = $controller->close(1);
echo "9-10. Seconde fermeture : "
    . ($resultat['success'] ? "acceptee (anormal !)" : "REFUSEE -> " . $resultat['error']) . PHP_EOL;