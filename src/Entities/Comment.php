<?php 

namespace App\Entities;

use App\Contracts\NotifiableInterface;
use InvalidArgumentException;

class Comment implements NotifiableInterface
{
    private User $author;      
    private string $content;
    private int $ticketId;     

    public function __construct(User $author, string $content, int $ticketId)
    {
        $content = trim($content);

        if ($content === '') {
            throw new InvalidArgumentException("Le commentaire ne peut pas etre vide.");
        }

        $this->author = $author;
        $this->content = $content;
        $this->ticketId = $ticketId;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getTicketId(): int
    {
        return $this->ticketId;
    }

   
    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a ete ajoute au ticket #' . $this->ticketId . '.';
    }
}