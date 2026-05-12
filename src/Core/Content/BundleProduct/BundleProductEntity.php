<?php declare(strict_types=1);

namespace ProductBundle\Core\Content\BundleProduct;

use ProductBundle\Core\Content\Bundle\BundleEntity;
use Shopware\Core\Content\Product\ProductEntity;
use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;

class BundleProductEntity extends Entity
{
    use EntityIdTrait;

    protected string $productBundleId;

    protected string $productId;

    protected int $quantity;

    protected ?BundleEntity $bundle = null;

    protected ?ProductEntity $product = null;

    public function getProductBundleId(): string
    {
        return $this->productBundleId;
    }

    public function setProductBundleId(string $productBundleId): void
    {
        $this->productBundleId = $productBundleId;
    }

    public function getProductId(): string
    {
        return $this->productId;
    }

    public function setProductId(string $productId): void
    {
        $this->productId = $productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getBundle(): ?BundleEntity
    {
        return $this->bundle;
    }

    public function setBundle(?BundleEntity $bundle): void
    {
        $this->bundle = $bundle;
    }

    public function getProduct(): ?ProductEntity
    {
        return $this->product;
    }

    public function setProduct(?ProductEntity $product): void
    {
        $this->product = $product;
    }
}