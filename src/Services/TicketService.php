<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\TicketAlreadyClosedException;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;

class TicketService
{
    // Constructeur raccourci (cours, diapo 70) : cree la propriete $repository ET la remplit.
    // Le type est l'INTERFACE : le service ne sait pas comment les tickets sont stockes.
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    // Regle 1 : creation d'un ticket
    public function createTicket(string $title, string $description, User $requester): Ticket
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException("Le titre du ticket est obligatoire.");
        }

        if (trim($description) === '') {
            throw new InvalidArgumentException("La description du ticket est obligatoire.");
        }

        // id = null : c'est le repository qui donnera l'identifiant.
        // Statut initial "ouvert", priorite par defaut "normale", demandeur = $requester.
        $ticket = new Ticket(null, $title, $description, 'normale', 'ouvert', $requester);

        return $this->repository->save($ticket);
    }

    // Regle 2 : consultation. Introuvable = erreur explicite.
    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException("Ticket introuvable (id : " . $id . ").");
        }

        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    // Regle 3 : on ne ferme pas un ticket deja ferme
    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);     // lance deja l'erreur si introuvable

        if ($ticket->getStatus() === 'ferme') {
            throw new TicketAlreadyClosedException("Le ticket #" . $id . " est deja ferme.");
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    // Regle 4 : suppression. delete() rend false si l'id n'existe pas.
    public function deleteTicket(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new TicketNotFoundException("Impossible de supprimer : ticket #" . $id . " introuvable.");
        }
    }
}