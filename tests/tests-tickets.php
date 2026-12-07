<?php

require_once __DIR__ . '/../src/Ticket.php';

function afficherTest(string $nom, bool $reussi): void
{
    
    echo ($reussi ? "[OK]    " : "[ECHEC] ") . $nom . PHP_EOL;
}


echo "=== T01 / T02 : creation de deux tickets ===" . PHP_EOL;

$t1 = new Ticket(1, "Ordinateur ne demarre plus", "Ecran noir au demarrage", "haute", "ouvert");
$t2 = new Ticket(2, "Impossible d'acceder a la messagerie", "Mot de passe refuse", "normale", "ouvert");

afficherTest("T01 : un objet Ticket est cree", $t1 instanceof Ticket);
afficherTest("T02 : les deux tickets ont des identifiants differents", $t1->getId() !== $t2->getId());
afficherTest("T02 : les deux tickets ont des titres differents", $t1->getTitle() !== $t2->getTitle());

echo $t1->getTitle() . PHP_EOL;
echo $t2->getTitle() . PHP_EOL;
echo PHP_EOL;

echo "=== T03 / T04 : lecture et modification du titre ===" . PHP_EOL;

afficherTest("T03 : getTitle() renvoie le bon titre", $t1->getTitle() === "Ordinateur ne demarre plus");

$t1->changeTitle("PC en panne");
afficherTest("T04 : le nouveau titre est enregistre", $t1->getTitle() === "PC en panne");


afficherTest("T02 : le ticket 2 n'a pas ete modifie", $t2->getTitle() === "Impossible d'acceder a la messagerie");
echo PHP_EOL;

echo "=== T07 : titre vide ===" . PHP_EOL;

$exceptionLancee = false;      
try {
    $t1->changeTitle("   ");        
} catch (InvalidArgumentException $e) {
    $exceptionLancee = true;        // l'exception est arrivée : c'est ce qu'on veut
}
afficherTest("T07 : un titre vide est refuse", $exceptionLancee);
afficherTest("T07 : l'ancien titre est conserve", $t1->getTitle() === "PC en panne");
echo PHP_EOL;


echo "=== T05 / T06 : priorites ===" . PHP_EOL;

$t1->changePriority("critique");
afficherTest("T05 : la priorite 'critique' est acceptee", $t1->getPriority() === "critique");

$exceptionLancee = false;
try {
    $t1->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    $exceptionLancee = true;
}
afficherTest("T06 : la priorite 'urgente++' est refusee", $exceptionLancee);
afficherTest("T06 : l'ancienne priorite est conservee", $t1->getPriority() === "critique");
echo PHP_EOL;


echo "=== Etats ===" . PHP_EOL;

$t1->changeStatus("en_cours");
afficherTest("l'etat 'en_cours' est accepte", $t1->getStatus() === "en_cours");

$exceptionLancee = false;
try {
    $t1->changeStatus("termine");   // pas dans la liste autorisée
} catch (InvalidArgumentException $e) {
    $exceptionLancee = true;
}
afficherTest("l'etat 'termine' est refuse", $exceptionLancee);
echo PHP_EOL;

// ============================================================
// Création d'un ticket invalide : le constructeur doit refuser
// ============================================================
echo "=== Constructeur avec valeur invalide ===" . PHP_EOL;

$exceptionLancee = false;
try {
    new Ticket(99, "Test", "Description", "tres_urgente", "ouvert");
} catch (InvalidArgumentException $e) {
    $exceptionLancee = true;
}
afficherTest("impossible de creer un ticket avec une priorite invalide", $exceptionLancee);
echo PHP_EOL;

// ============================================================
// T08 : fermer un ticket
// ============================================================
echo "=== T08 : fermeture ===" . PHP_EOL;

$t1->close();
afficherTest("T08 : l'etat devient 'ferme'", $t1->getStatus() === "ferme");
echo PHP_EOL;

// ============================================================
// T09 : accès direct à une propriété privée
// ============================================================
echo "=== T09 : acces direct a une propriete privee ===" . PHP_EOL;

$erreurLancee = false;
try {
    $nomPropriete = 'title';        // on met le nom dans une variable
    echo $t1->$nomPropriete;        // PHP refuse toujours : title est private
} catch (Error $e) {                // attention : "Error", pas "InvalidArgumentException"
    $erreurLancee = true;
}

// ============================================================
// Scénario de l'activité 3 : le ticket "Problème imprimante"
// ============================================================
echo "=== Scenario : probleme imprimante ===" . PHP_EOL;

$imprimante = new Ticket(10, "Probleme imprimante", "L'imprimante ne repond plus", "normale", "ouvert");

echo "--- Avant ---" . PHP_EOL;
$imprimante->display();                                 // 1 et 2 : créer puis afficher

$imprimante->changeTitle("Imprimante hors service");    // 3 : changer le titre
$imprimante->changePriority("haute");                   // 4 : changer la priorité
$imprimante->close();                                   // 5 : fermer le ticket

echo "--- Apres ---" . PHP_EOL;
$imprimante->display();                                 // 6 : réafficher

afficherTest("le titre a bien change", $imprimante->getTitle() === "Imprimante hors service");
afficherTest("la priorite a bien change", $imprimante->getPriority() === "haute");
afficherTest("le ticket est bien ferme", $imprimante->getStatus() === "ferme");