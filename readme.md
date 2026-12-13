# Projet Helpdesk (IPSSI, POO avec PHP 8.4)

Application de gestion de tickets informatiques, organisée en couches.
Les données sont stockées en mémoire (pas de base de données).

## Prérequis

- PHP 8.4
- Composer

## Installation


composer dump-autoload


## Lancer le projet

php public/index.php


## Structure


src/
 Entities/       objets métier (User, Client, Technician, Ticket, Comment)
Repositories/   accès aux données (interface + version en mémoire)
 Services/       règles métier (TicketService)
 Controllers/    coordination des demandes (TicketController)
 Exceptions/     erreurs métier (TicketNotFoundException, TicketAlreadyClosedException)
 Contracts/      interfaces (NotifiableInterface)
public/index.php    scénario de démonstration
tests/              scripts de test


## Fonctionnalités

- Créer, consulter, lister, fermer et supprimer un ticket.
- Règles : titre et description obligatoires, un ticket fermé ne peut pas être refermé.

## Tests


php tests/InMemoryTicketRepositoryTest.php
php tests/TicketServiceTest.php
php tests/TicketControllerTest.php

Chaque test affiche `[OK]` ou `[ECHEC]`.

## Limites connues

- Les tickets sont perdus à la fin du script (stockage en mémoire).
- Pas d'interface web : les résultats s'affichent dans le terminal.