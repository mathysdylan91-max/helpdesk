<?php 

class Comment
{
    private User $author;        // objet : l'auteur du commentaire
    private string $content;
    private int $ticketId;       // numero du ticket auquel il appartient

    public function __construct(User $author, string $content, int $ticketId)
    {
        $content = trim($content);

        // Un commentaire vide n'a pas de sens : on refuse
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
}

