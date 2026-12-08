<?php
require_once __DIR__ . '/User.php';

class Technician extends User
{
    // Propriete propre au technicien (pas dans User)
    private string $speciality;

    public function __construct(int $id, string $name, string $email, string $speciality)
    {
        // parent::__construct = appelle le constructeur de User pour la partie commune
        // (cours p. 24-25). Pas besoin de recopier id, name et email.
        parent::__construct($id, $name, $email);

        $this->speciality = trim($speciality);
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}
?>