<?php

require_once __DIR__ . '/src/Entity/Client.php';
require_once __DIR__ . '/src/Entity/Technician.php';
require_once __DIR__ . '/src/Entity/Ticket.php';
require_once __DIR__ . '/src/Entity/Comment.php';
require_once __DIR__ . '/src/Service/notification_functions.php';


$client = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Reseau");


$tickets = [
    new Ticket(1, "Ordinateur ne demarre plus", "Le PC ne s'allume plus", "haute", "ouvert", $client),
    new Ticket(2, "Probleme de connexion Wi-Fi", "Le Wi-Fi se coupe", "normale", "ouvert", $client),
    new Ticket(3, "Acces a la messagerie impossible", "Erreur de connexion", "critique", "ouvert", $client),
];

echo "=== Etat initial ===" . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
    echo PHP_EOL;
}


$tickets[0]->changePriority("critique");
$tickets[1]->changeTitle("Wi-Fi instable au 2eme etage");
$tickets[2]->close();


$tickets[0]->assignTo($technician);
$tickets[0]->addComment(new Comment($client, "Toujours en panne ce matin.", $tickets[0]->getId()));
$tickets[0]->addComment(new Comment($technician, "Je m'en occupe.", $tickets[0]->getId()));


try {
    $tickets[1]->changePriority("inconnue");
} catch (InvalidArgumentException $e) {
    echo "Valeur refusee : " . $e->getMessage() . PHP_EOL . PHP_EOL;
}

echo "=== Etat final ===" . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
    echo PHP_EOL;
}

echo "=== Notifications ===" . PHP_EOL;
displayNotification($tickets[0]);
displayNotification($tickets[0]->getComments()[0]);
