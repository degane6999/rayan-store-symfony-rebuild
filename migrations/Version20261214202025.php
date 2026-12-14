<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261214202025 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute des contraintes CHECK sur le stock des produits et la note des avis';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product ADD CONSTRAINT chk_product_stock CHECK (stock >= 0)');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT chk_review_rating CHECK (rating BETWEEN 1 AND 5)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product DROP CONSTRAINT chk_product_stock');
        $this->addSql('ALTER TABLE review DROP CONSTRAINT chk_review_rating');
    }
}