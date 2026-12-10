<?php

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Service/notification_functions.php';


function check(string $nom, bool $reussi): void
{
    echo ($reussi ? "[OK]    " : "[ECHEC] ") . $nom . PHP_EOL;
}

$client = new Client(1, "Alice Martin", "alice@example.com");
$technician = new Technician(2, "Karim Dupont", "karim@example.com", "Reseau");
$ticket = new Ticket(12, "Connexion impossible", "Plus de reseau", "haute", "ouvert", $client);

echo "=== Utilisateurs ===" . PHP_EOL;


$erreur = false;
try {
    $nomClasse = 'User';                       
    $user = new $nomClasse(3, "Test", "t@example.com");
} catch (Error $e) {
    $erreur = true;
}
check("User abstraite : new User() est refuse", $erreur);

check("Role du client", $client->getRole() === "Client");
check("Role du technicien", $technician->getRole() === "Technicien");
check("Specialite du technicien", $technician->getSpeciality() === "Reseau");
check("Client est un User", $client instanceof User);
check("Technician est un User", $technician instanceof User);

$erreur = false;
try { new Client(4, "Bob", "pas-un-email"); } catch (InvalidArgumentException $e) { $erreur = true; }
check("E-mail invalide refuse", $erreur);

$erreur = false;
try { new Client(5, "   ", "bob@example.com"); } catch (InvalidArgumentException $e) { $erreur = true; }
check("Nom vide refuse", $erreur);

echo PHP_EOL . "=== Relations du ticket ===" . PHP_EOL;

check("Le createur est le client", $ticket->getCreator() === $client);
check("Sans affectation : null", $ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);
check("Le technicien affecte est le bon", $ticket->getAssignedTechnician() === $technician);

$ticket->unassign();
check("unassign() retire le technicien", $ticket->getAssignedTechnician() === null);

check("Au depart : 0 commentaire", count($ticket->getComments()) === 0);

$c1 = new Comment($client, "Premier message", $ticket->getId());
$c2 = new Comment($technician, "Deuxieme message", $ticket->getId());
$ticket->addComment($c1);
$ticket->addComment($c2);

check("2 commentaires ajoutes", count($ticket->getComments()) === 2);
check("Les commentaires sont les bons",
    $ticket->getComments()[0] === $c1 && $ticket->getComments()[1] === $c2);

echo PHP_EOL . "=== Interface et polymorphisme ===" . PHP_EOL;

check("Ticket implemente NotifiableInterface", $ticket instanceof NotifiableInterface);
check("Comment implemente NotifiableInterface", $c1 instanceof NotifiableInterface);
check("Message du ticket non vide", $ticket->getNotificationMessage() !== '');
check("Message du commentaire non vide", $c1->getNotificationMessage() !== '');


displayNotification($ticket);
displayNotification($c1);

foreach ([$ticket, $c1] as $item) {
    displayNotification($item);
}