<?php

abstract class User
{
  
    protected int $id;
    protected string $name;
    protected string $email;

    public function __construct(int $id, string $name, string $email)
    {
        $this->id = $id;
      
        $this->setName($name);
        $this->setEmail($email);
    }

 
    abstract public function getRole(): string;

   

    public function setName(string $name): void
    {
        $name = trim($name);             

        if ($name === '') {              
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

   
    public function getDisplayName(): string
    {
        return $this->name . " (" . $this->getRole() . ")";
    }
}
