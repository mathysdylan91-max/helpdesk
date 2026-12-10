# Projet Helpdesk

Application de gestion de tickets informatiques, écrite en PHP orienté objet.
Les objets sont manipulés en mémoire (pas de base de données).

## Prérequis

php -v

## Lancer le projet


php index.php

## Lancer les tests


php tests/tests-tickets.php


Chaque test affiche `[OK]` ou `[ECHEC]`.

## Fonctionnalités

- Jour 1 : classe Ticket avec des propriétés privées et validation des valeurs.
- Jour 2 :
  - classe abstraite User avec ses classes filles Client et Technician ;
  - un ticket garde son créateur, un technicien affecté et ses commentaires ;
  - interface `NotifiableInterface` implémentée par Ticket et Comment.

## Organisation

Les classes sont rangées dans src/Entity (Ticket a été déplacée depuis src),
les interfaces dans src/Contract et les fonctions utilitaires dans src/Service.

## Choix de conception

- Un ticket ne dérive pas de User : il possède un créateur, c'est une relation entre objets.
- Le créateur est le dernier paramètre du constructeur de Ticket.

## Difficultés rencontrées
- Le tp n'a pas ete faciles a faire mais je me suis quand meme débrouillé pour le faire mais sinon dans le tout ca va 