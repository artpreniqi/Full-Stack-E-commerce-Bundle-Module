<?php declare(strict_types=1);

namespace ProductBundle\Core\Content\BundleProduct;

use ProductBundle\Core\Content\Bundle\BundleDefinition;
use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\CreatedAtField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IntField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToOneAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\UpdatedAtField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;

class BundleProductDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'product_bundle_assigned_products';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return BundleProductEntity::class;
    }

    public function getCollectionClass(): string
    {
        return BundleProductCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new Required(), new PrimaryKey()),

            (new FkField('product_bundle_id', 'productBundleId', BundleDefinition::class))
                ->addFlags(new Required()),

            (new FkField('product_id', 'productId', ProductDefinition::class))
                ->addFlags(new Required()),

            (new IntField('quantity', 'quantity'))
                ->addFlags(new Required()),

            new ManyToOneAssociationField(
                'bundle',
                'product_bundle_id',
                BundleDefinition::class,
                'id'
            ),

            new ManyToOneAssociationField(
                'product',
                'product_id',
                ProductDefinition::class,
                'id'
            ),

            new CreatedAtField(),
            new UpdatedAtField(),
        ]);
    }
}