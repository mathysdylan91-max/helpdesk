<?php

// On charge le fichier qui contient la classe.
// __DIR__ = le dossier du fichier actuel, "/../" = on remonte d'un dossier.
require_once __DIR__ . '/../src/Ticket.php';

// "new Ticket(...)" crée un objet. Les valeurs sont dans le même ordre que le constructeur.
$ticket1 = new Ticket(1, "Ordinateur ne demarre plus", "Ecran noir", "haute", "ouvert");
$ticket2 = new Ticket(2, "Impossible d'acceder a la messagerie", "Mot de passe refuse", "normale", "ouvert");

// "->" permet d'aller lire une propriété de l'objet.
// PHP_EOL = retour à la ligne.
echo $ticket1->title . PHP_EOL;
echo $ticket2->title . PHP_EOL;

// Scénario de l'activité 3
$ticket = new Ticket(10, "Probleme imprimante", "Ne imprime plus", "normale", "ouvert");

$ticket->display();                          // 1. afficher
$ticket->changeTitle("Imprimante hors service"); // 2. changer le titre
$ticket->changePriority("haute");            // 3. changer la priorité
$ticket->close();                            // 4. fermer
$ticket->display();                          // 5. réafficher : on voit les changements