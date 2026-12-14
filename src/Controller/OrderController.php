<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\OrderRepository;
use App\Security\Voter\OrderVoter;
use App\Service\OrderService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Historique et détail des commandes du client, et annulation.
 *
 * Les droits d'accès à chaque commande sont vérifiés par OrderVoter.
 */
#[IsGranted('ROLE_USER')]
class OrderController extends AbstractController
{
    use AuthenticatedUserTrait;

    /**
     * Liste des commandes de l'utilisateur connecté.
     */
    #[Route('/mes-commandes', name: 'app_orders', methods: ['GET'])]
    public function index(OrderRepository $orders): Response
    {
        return $this->render('order/index.html.twig', [
            'orders' => $orders->findByUser($this->getAppUser()),
        ]);
    }

    /**
     * Détail d'une commande (uniquement si elle appartient à l'utilisateur, ou pour un admin).
     */
    #[Route('/commande/{orderNumber}', name: 'app_order_show', methods: ['GET'])]
    public function show(string $orderNumber, OrderRepository $orders): Response
    {
        $order = $orders->findOneByOrderNumber($orderNumber);
        if (!$order) {
            throw $this->createNotFoundException();
        }
        // Renvoie une erreur 403 si OrderVoter refuse l'accès.
        $this->denyAccessUnlessGranted(OrderVoter::VIEW, $order);

        return $this->render('order/show.html.twig', ['order' => $order]);
    }

    /**
     * Annule une commande et remet le stock (si son statut le permet encore).
     */
    #[Route('/commande/{orderNumber}/annuler', name: 'app_order_cancel', methods: ['POST'])]
    public function cancel(string $orderNumber, Request $request, OrderRepository $orders, OrderService $orderService): Response
    {
        $order = $orders->findOneByOrderNumber($orderNumber);
        if (!$order) {
            throw $this->createNotFoundException();
        }
        $this->denyAccessUnlessGranted(OrderVoter::CANCEL, $order);

        if (!$this->isCsrfTokenValid('order-cancel-'.$order->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $orderService->cancel($order);
        $this->addFlash('success', 'Commande annulée.');

        return $this->redirectToRoute('app_orders');
    }
}
