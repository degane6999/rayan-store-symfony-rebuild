<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Accès aux produits en base : recherche, filtres par catégorie, nouveautés.
 *
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Retrouve un produit à partir de son slug (URL de la fiche produit).
     */
    public function findOneBySlug(string $slug): ?Product
    {
        return $this->findOneBy(['slug' => $slug]);
    }

    /**
     * Produits d'une catégorie, du plus récent au plus ancien.
     *
     * @return Product[]
     */
    public function findByCategory(Category $category): array
    {
        return $this->findBy(['category' => $category], ['createdAt' => 'DESC']);
    }

    /**
     * Recherche plein texte simple (nom ou description), insensible à la casse, limitée à 50 résultats.
     *
     * @return Product[]
     */
    public function search(string $query): array
    {
        // Échappe % et _ : saisis par l'utilisateur, ils seraient sinon interprétés comme jokers par LIKE.
        $escaped = addcslashes(trim($query), '%_\\');

        return $this->createQueryBuilder('p')
            ->where('LOWER(p.name) LIKE :q')
            ->orWhere('LOWER(p.description) LIKE :q')
            ->setParameter('q', '%'.strtolower($escaped).'%')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults(50)
            ->getQuery()
            ->getResult();
    }

    /**
     * Derniers produits ajoutés (affichés sur la page d'accueil).
     *
     * @return Product[]
     */
    public function findLatest(int $limit = 8): array
    {
        return $this->createQueryBuilder('p')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
