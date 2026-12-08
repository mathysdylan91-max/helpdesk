<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Technician.php';
require_once __DIR__ . '/Comment.php';

class Ticket
{
    // Regles metier du Jour 1 (inchangees)
    private const PRIORITES = ['basse', 'normale', 'haute', 'critique'];
    private const ETATS = ['ouvert', 'en_cours', 'ferme'];

    // Proprietes du Jour 1
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    // NOUVELLES proprietes : les relations avec d'autres objets
    private User $creator;                          // obligatoire : qui a cree le ticket
    private ?Technician $assignedTechnician = null; // "?" = peut etre absent (null)
    private array $comments = [];                   // collection initialisee : tableau vide

    // On AJOUTE $creator a la fin des parametres : les anciens appels changent peu
    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;

        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
    }

    // ----- Getters du Jour 1 -----
    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getPriority(): string { return $this->priority; }
    public function getStatus(): string { return $this->status; }

    // ----- Relation : le createur -----
    public function getCreator(): User
    {
        return $this->creator;
    }

    // ----- Relation : le technicien -----

    // Affecte le ticket a un technicien
    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    // Retourne le technicien, ou null si personne n'est affecte
    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    // Retire l'affectation
    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    // ----- Relation : les commentaires -----

    // Ajoute un commentaire a la fin du tableau
    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;    // [] = "ajoute a la fin"
    }

    // Retourne tous les commentaires
    public function getComments(): array
    {
        return $this->comments;
    }

    // ----- Methodes metier du Jour 1 -----

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException("Le titre ne peut pas etre vide.");
        }
        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        if (!in_array($newPriority, self::PRIORITES, true)) {
            throw new InvalidArgumentException("Priorite invalide.");
        }
        $this->priority = $newPriority;
    }

    public function changeStatus(string $newStatus): void
    {
        if (!in_array($newStatus, self::ETATS, true)) {
            throw new InvalidArgumentException("Etat invalide.");
        }
        $this->status = $newStatus;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }

    // Affichage complet : on utilise les relations a travers les methodes des autres objets
    public function display(): void
    {
        echo "Ticket #" . $this->id . PHP_EOL;
        echo "  Titre       : " . $this->title . PHP_EOL;
        echo "  Description : " . $this->description . PHP_EOL;
        echo "  Priorite    : " . $this->priority . PHP_EOL;
        echo "  Etat        : " . $this->status . PHP_EOL;
        echo "  Createur    : " . $this->creator->getDisplayName() . PHP_EOL;

        if ($this->assignedTechnician === null) {
            echo "  Technicien  : non affecte" . PHP_EOL;
        } else {
            echo "  Technicien  : " . $this->assignedTechnician->getDisplayName()
                . " - " . $this->assignedTechnician->getSpeciality() . PHP_EOL;
        }

        echo "  Commentaires : " . count($this->comments) . PHP_EOL;
        foreach ($this->comments as $comment) {
            echo "    - " . $comment->getAuthor()->getName()
                . " : " . $comment->getContent() . PHP_EOL;
        }
    }
}