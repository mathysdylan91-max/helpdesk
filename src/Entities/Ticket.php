<?php 

namespace App\Entities;

use App\Contracts\NotifiableInterface;
use InvalidArgumentException;

class Ticket implements NotifiableInterface
{
 
    private const PRIORITES = ['basse', 'normale', 'haute', 'critique'];
    private const ETATS = ['ouvert', 'en_cours', 'ferme'];

 
    private ?int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    
    private User $creator;                         
    private ?Technician $assignedTechnician = null;
    private array $comments = [];                  
    public function __construct(
        ?int $id,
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

   
    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getPriority(): string { return $this->priority; }
    public function getStatus(): string { return $this->status; }

        
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function getCreator(): User
    {
        return $this->creator;
        
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;    
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;        
    }

    public function getComments(): array
    {
        return $this->comments;
    }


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

   
    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' "' . $this->title
            . '" est actuellement ' . $this->status . '.';
    }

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

?>