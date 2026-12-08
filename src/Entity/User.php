<?php
// ============================================================
// FICHIER : src/Entity/User.php
// ============================================================

// "abstract" = on ne peut pas faire "new User(...)". Elle sert de modele commun.
abstract class User
{
    // "protected" = accessible dans User ET dans les classes enfants (cours p. 10)
    protected int $id;
    protected string $name;
    protected string $email;

    public function __construct(int $id, string $name, string $email)
    {
        $this->id = $id;
        // On passe par les setters pour que la validation soit appliquee des la creation
        $this->setName($name);
        $this->setEmail($email);
    }

    // Methode abstraite : pas de corps ici. Chaque classe enfant DOIT l'ecrire.
    abstract public function getRole(): string;

    // ----- Setters avec validation (cours p. 12 et 18) -----

    public function setName(string $name): void
    {
        $name = trim($name);              // enleve les espaces autour

        if ($name === '') {               // attention : '' (vide), pas ' ' (un espace)
            throw new InvalidArgumentException("Le nom est obligatoire.");
        }

        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        // filter_var verifie le format d'une adresse e-mail (cours p. 16)
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email invalide.");
        }

        $this->email = $email;
    }

    // ----- Getters -----

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    // Methode commune : utilise getRole(), qui est differente selon l'objet reel
    public function getDisplayName(): string
    {
        return $this->name . " (" . $this->getRole() . ")";
    }
}
