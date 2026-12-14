<?php

declare(strict_types=1);

namespace App\Exception;

/**
 * Levée quand la quantité demandée dépasse le stock disponible d'un produit.
 *
 * Exception « métier » : elle annule proprement la commande en cours et le
 * contrôleur affiche un message à l'utilisateur.
 */
class OutOfStockException extends \RuntimeException
{
}
