<?php

namespace App\Exceptions;

use RuntimeException;

// Une exception "metier" : son nom dit tout (cours, diapo 57)
class TicketNotFoundException extends RuntimeException
{
}