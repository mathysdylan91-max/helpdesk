<?php

namespace App\Repositories;

use App\Entities\Ticket;


interface TicketRepositoryInterface
{
    public function save(Ticket $ticket): Ticket;

    public function findById(int $id): ?Ticket;   // ?Ticket = un Ticket OU null

    public function findAll(): array;

    public function delete(int $id): bool;
}