<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Cart;
use App\Entity\Product;
use App\Entity\User;
use App\Repository\CartRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Gestion du panier de l'utilisateur connecté.
 *
 * Chaque utilisateur possède au plus un panier (relation OneToOne), créé à la
 * volée lors du premier ajout. Les modifications sont enregistrées en base
 * immédiatement via flush().
 */
class CartService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CartRepository $carts,
        private readonly StockService $stock,
    ) {
    }

    /**
     * Retourne le panier de l'utilisateur, en le créant s'il n'existe pas encore.
     */
    public function getOrCreateCartForUser(User $user): Cart
    {
        $cart = $this->carts->findOneByUser($user);
        if (null === $cart) {
            $cart = new Cart($user);
            $this->em->persist($cart);
            $this->em->flush();
        }

        return $cart;
    }

    /**
     * Ajoute un produit au panier (ou augmente sa quantité s'il y est déjà).
     *
     * Le stock est vérifié dès l'ajout pour prévenir l'utilisateur au plus tôt ;
     * la vérification définitive (avec verrou) est refaite au moment de la commande.
     *
     * @throws \InvalidArgumentException si la quantité n'est pas positive
     * @throws \App\Exception\OutOfStockException si le stock est insuffisant
     */
    public function addToCart(User $user, Product $product, int $quantity): Cart
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be positive.');
        }
        $this->stock->assertAvailable($product, $quantity);
        $cart = $this->getOrCreateCartForUser($user);
        $cart->addProduct($product, $quantity);
        $this->em->flush();

        return $cart;
    }

    /**
     * Retire une ligne du panier à partir de son identifiant.
     *
     * On cherche la ligne dans le panier de l'utilisateur lui-même : impossible
     * ainsi de supprimer une ligne appartenant au panier de quelqu'un d'autre.
     */
    public function removeFromCart(Cart $cart, int $cartItemId): void
    {
        foreach ($cart->getItems() as $item) {
            if ($item->getId() === $cartItemId) {
                $cart->removeItem($item);
                $this->em->flush();

                return;
            }
        }
    }

    /**
     * Modifie la quantité d'une ligne du panier ; une quantité ≤ 0 supprime la ligne.
     */
    public function updateQuantity(Cart $cart, int $cartItemId, int $quantity): void
    {
        foreach ($cart->getItems() as $item) {
            if ($item->getId() === $cartItemId) {
                if ($quantity <= 0) {
                    $cart->removeItem($item);
                } else {
                    $item->setQuantity($quantity);
                }
                $this->em->flush();

                return;
            }
        }
    }
}
