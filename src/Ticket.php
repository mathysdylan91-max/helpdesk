<?php

// "class" = je déclare un modèle. Ticket = son nom (majuscule au début)
class Ticket
{
    // Les propriétés = les informations stockées dans chaque ticket.
    // "public" = accessible de partout. "int"/"string" = le type attendu.
    public int $id;
    public string $title;
    public string $description;
    public string $priority;
    public string $status;

    // Le constructeur : PHP l'appelle tout seul quand on écrit "new Ticket(...)".
    // Il reçoit les valeurs en paramètres.
    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        // $this = "cet objet-ci". On range chaque paramètre dans la propriété du même nom.
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
    }
}

?>
