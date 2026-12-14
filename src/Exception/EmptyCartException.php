<?php

declare(strict_types=1);

namespace App\Exception;

/**
 * Levée quand on tente de passer commande avec un panier vide.
 *
 * Exception « métier » : le contrôleur la transforme en message flash pour l'utilisateur.
 */
class EmptyCartException extends \RuntimeException
{
}
