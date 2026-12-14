<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Order;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Accès aux commandes en base, avec quelques requêtes dédiées.
 *
 * @extends ServiceEntityRepository<Order>
 */
class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    /**
     * Commandes d'un utilisateur, de la plus récente à la plus ancienne.
     *
     * @return Order[]
     */
    public function findByUser(User $user): array
    {
        return $this->findBy(['user' => $user], ['createdAt' => 'DESC']);
    }

    /**
     * Retrouve une commande par son numéro lisible (ex. CMD-20261028-A1B2C3D4).
     */
    public function findOneByOrderNumber(string $orderNumber): ?Order
    {
        return $this->findOneBy(['orderNumber' => $orderNumber]);
    }

    /**
     * Used to enforce "verified purchase" before allowing a review: true only if
     * $user has an order containing $product that is not pending/cancelled.
     */
    public function hasPurchased(User $user, Product $product): bool
    {
        $count = $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->join('o.items', 'oi')
            ->where('o.user = :user')
            ->andWhere('oi.product = :product')
            ->andWhere('o.status NOT IN (:excluded)')
            // Paramètres liés : aucune valeur n'est concaténée dans la requête (protection contre l'injection SQL).
            ->setParameter('user', $user)
            ->setParameter('product', $product)
            ->setParameter('excluded', [Order::STATUS_PENDING, Order::STATUS_CANCELLED])
            ->getQuery()
            ->getSingleScalarResult();

        return $count > 0;
    }

    /**
     * Statistiques globales pour le tableau de bord : nombre de commandes et chiffre d'affaires (hors annulées).
     *
     * @return array{orders: int, revenue_cents: int}
     */
    public function stats(): array
    {
        $rows = $this->createQueryBuilder('o')
            ->select('COUNT(o.id) as cnt', 'SUM(o.totalAmount) as revenue')
            ->where('o.status != :cancelled')
            ->setParameter('cancelled', Order::STATUS_CANCELLED)
            ->getQuery()
            ->getSingleResult();

        return [
            'orders' => (int) $rows['cnt'],
            'revenue_cents' => (int) round(((float) ($rows['revenue'] ?? 0)) * 100),
        ];
    }
}
