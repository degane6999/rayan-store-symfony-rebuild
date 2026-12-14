<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Ligne de commande (table « order_item »).
 *
 * Le nom et le prix du produit sont copiés (« snapshot ») au moment de l'achat :
 * si le vendeur modifie ensuite le produit, l'historique de la commande reste exact.
 */
#[ORM\Entity]
class OrderItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Order::class, inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false)]
    private Order $order;

    #[ORM\ManyToOne(targetEntity: Product::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Product $product;

    /**
     * Nom du produit au moment de l'achat.
     */
    #[ORM\Column(length: 180)]
    private string $productNameSnapshot;

    /**
     * Prix unitaire au moment de l'achat (DECIMAL(10,2)).
     */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $unitPriceSnapshot;

    #[ORM\Column(type: Types::INTEGER)]
    private int $quantity;

    public function __construct(Order $order, Product $product, int $quantity)
    {
        $this->order = $order;
        $this->product = $product;
        $this->productNameSnapshot = $product->getName();
        $this->unitPriceSnapshot = $product->getPrice();
        $this->quantity = $quantity;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrder(): Order
    {
        return $this->order;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function getProductNameSnapshot(): string
    {
        return $this->productNameSnapshot;
    }

    public function getUnitPriceSnapshot(): string
    {
        return $this->unitPriceSnapshot;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * Total de la ligne en centimes (prix figé × quantité).
     */
    public function getLineTotalCents(): int
    {
        return \App\Util\Money::multiply($this->unitPriceSnapshot, $this->quantity);
    }
}
