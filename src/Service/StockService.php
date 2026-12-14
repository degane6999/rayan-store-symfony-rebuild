<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Product;
use App\Exception\OutOfStockException;

/**
 * Règles de gestion du stock des produits.
 *
 * Centraliser ces opérations permet de les appeler toujours de la même façon
 * depuis OrderService, à l'intérieur de la transaction et sous verrou.
 */
class StockService
{
    /**
     * Vérifie que le produit a au moins $quantity unités en stock.
     *
     * @throws OutOfStockException if fewer than $quantity units are available
     */
    public function assertAvailable(Product $product, int $quantity): void
    {
        if ($product->getStock() < $quantity) {
            throw new OutOfStockException(sprintf('Product "%s" has only %d unit(s) in stock, %d requested.', $product->getName(), $product->getStock(), $quantity));
        }
    }

    /**
     * Retire $quantity unités du stock (lors d'une commande).
     */
    public function decrement(Product $product, int $quantity): void
    {
        $product->decrementStock($quantity);
    }

    /**
     * Remet $quantity unités en stock (lors d'une annulation).
     */
    public function restore(Product $product, int $quantity): void
    {
        $product->restoreStock($quantity);
    }
}
