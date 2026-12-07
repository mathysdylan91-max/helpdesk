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
        // Affiche les infos. "void" = la méthode ne renvoie rien, elle fait juste une action.
    public function display(): void
    {
        echo "Ticket #" . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorite : " . $this->priority . PHP_EOL;
        echo "Etat : " . $this->status . PHP_EOL;
    }

    // Reçoit un nouveau titre en paramètre et remplace l'ancien
    public function changeTitle(string $newTitle): void
    {
        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        $this->priority = $newPriority;
    }

    // Pas de paramètre : on met toujours "ferme"
    public function close(): void
    {
        $this->status = "ferme";
    }
}

?>
