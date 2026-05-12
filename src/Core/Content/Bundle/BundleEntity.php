<?php declare(strict_types=1);

namespace ProductBundle\Core\Content\Bundle;

use ProductBundle\Core\Content\BundleProduct\BundleProductCollection;
use ProductBundle\Core\Content\BundleTranslation\BundleTranslationCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;

class BundleEntity extends Entity
{
    use EntityIdTrait;

    protected ?string $name = null;

    protected ?BundleTranslationCollection $translations = null;

    protected ?BundleProductCollection $bundleProducts = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getTranslations(): ?BundleTranslationCollection
    {
        return $this->translations;
    }

    public function setTranslations(BundleTranslationCollection $translations): void
    {
        $this->translations = $translations;
    }

    public function getBundleProducts(): ?BundleProductCollection
    {
        return $this->bundleProducts;
    }

    public function setBundleProducts(BundleProductCollection $bundleProducts): void
    {
        $this->bundleProducts = $bundleProducts;
    }
}