<?php declare(strict_types=1);

namespace ProductBundle\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1776897477CreateBundleProductTable extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1776897477;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement("
            CREATE TABLE IF NOT EXISTS `product_bundle_assigned_products` (
                `id` BINARY(16) NOT NULL,
                `product_bundle_id` BINARY(16) NOT NULL,
                `product_id` BINARY(16) NOT NULL,
                `quantity` INT NOT NULL DEFAULT 1,
                `created_at` DATETIME(3) NOT NULL,
                `updated_at` DATETIME(3) NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
    }

    public function updateDestructive(Connection $connection): void
    {
    }
}