<?php

namespace App\Contracts;

interface NotifiableInterface
{
    public function getNotificationMessage(): string;
}
