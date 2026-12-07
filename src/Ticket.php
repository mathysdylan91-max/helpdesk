<?php

class Ticket
{
    // Les seules valeurs autorisees (regles metier)
    private const PRIORITES = ['basse', 'normale', 'haute', 'critique'];
    private const ETATS = ['ouvert', 'en_cours', 'ferme'];

    // Proprietes PRIVEES : on ne peut les lire/modifier que via les methodes
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    // Le constructeur : appele automatiquement avec "new Ticket(...)"
    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->description = $description;

        // On passe par les methodes de controle : un ticket invalide ne peut pas etre cree
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
    }

    // ----- GETTERS : permettent de LIRE les proprietes privees -----

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // ----- METHODES METIER avec controle des valeurs -----

    // Refuse un titre vide ou fait seulement d'espaces
    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException("Le titre ne peut pas etre vide.");
        }
        $this->title = $newTitle;
    }

    // Refuse une priorite qui n'est pas dans la liste
    public function changePriority(string $newPriority): void
    {
        if (!in_array($newPriority, self::PRIORITES, true)) {
            throw new InvalidArgumentException("Priorite invalide.");
        }
        $this->priority = $newPriority;
    }

    // Refuse un etat qui n'est pas dans la liste
    public function changeStatus(string $newStatus): void
    {
        if (!in_array($newStatus, self::ETATS, true)) {
            throw new InvalidArgumentException("Etat invalide.");
        }
        $this->status = $newStatus;
    }

    // Passe le ticket a l'etat ferme
    public function close(): void
    {
        $this->status = 'ferme';
    }

    // Affiche les informations du ticket
    public function display(): void
    {
        echo "Ticket #" . $this->id . PHP_EOL;
        echo "  Titre       : " . $this->title . PHP_EOL;
        echo "  Description : " . $this->description . PHP_EOL;
        echo "  Priorite    : " . $this->priority . PHP_EOL;
        echo "  Etat        : " . $this->status . PHP_EOL;
    }
}