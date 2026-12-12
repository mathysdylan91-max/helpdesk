<?php

namespace App\Controllers;

use App\Entities\User;
use App\Exceptions\TicketAlreadyClosedException;
use App\Exceptions\TicketNotFoundException;
use App\Services\TicketService;
use InvalidArgumentException;

class TicketController
{
    
    public function __construct(
        private TicketService $ticketService
    ) {
    }

  
    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    
    public function show(int $id): array
    {
        try {
            $ticket = $this->ticketService->getTicket($id);

            return ['success' => true, 'ticket' => $ticket];
        } catch (TicketNotFoundException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

   
    public function create(string $title, string $description, User $requester): array
    {
        try {
            $ticket = $this->ticketService->createTicket($title, $description, $requester);

            return ['success' => true, 'ticket' => $ticket];
        } catch (InvalidArgumentException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

 
    public function close(int $id): array
    {
        try {
            $ticket = $this->ticketService->closeTicket($id);

            return ['success' => true, 'ticket' => $ticket];
        } catch (TicketNotFoundException | TicketAlreadyClosedException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}