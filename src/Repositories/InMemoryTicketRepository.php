<?php

namespace App\Repositories;

use App\Entities\Ticket;


class InMemoryTicketRepository implements TicketRepositoryInterface
{
   
    private array $tickets = [];

    
    private int $nextId = 1;

    public function save(Ticket $ticket): Ticket
    {
        
        if ($ticket->getId() === null) {
            $ticket->setId($this->nextId);
            $this->nextId++;
        }

     
        if ($ticket->getId() >= $this->nextId) {
            $this->nextId = $ticket->getId() + 1;
        }

        
        $this->tickets[$ticket->getId()] = $ticket;

        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
      
        return $this->tickets[$id] ?? null;
    }

    public function findAll(): array
    {
       
        return array_values($this->tickets);
    }

    public function delete(int $id): bool
    {
       
        if (!isset($this->tickets[$id])) {
            return false;               
        }

        unset($this->tickets[$id]);    
        return true;
    }
}