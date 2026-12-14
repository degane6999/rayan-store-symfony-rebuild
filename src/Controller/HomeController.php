<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Page d'accueil et pages légales (CGV, mentions légales).
 */
class HomeController extends AbstractController
{
    /**
     * Page d'accueil avec les 8 derniers produits ajoutés.
     */
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(ProductRepository $products): Response
    {
        return $this->render('home/index.html.twig', [
            'featured' => $products->findLatest(8),
        ]);
    }

    /**
     * Conditions générales de vente.
     */
    #[Route('/legal/cgv', name: 'app_legal_cgv', methods: ['GET'])]
    public function cgv(): Response
    {
        return $this->render('legal/cgv.html.twig');
    }

    /**
     * Mentions légales.
     */
    #[Route('/legal/mentions', name: 'app_legal_mentions', methods: ['GET'])]
    public function mentions(): Response
    {
        return $this->render('legal/mentions.html.twig');
    }
}
