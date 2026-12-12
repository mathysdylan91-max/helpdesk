
<?php

function check(string $nom, bool $reussi): void
{
    echo ($reussi ? "[OK]    " : "[ECHEC] ") . $nom . PHP_EOL;
}