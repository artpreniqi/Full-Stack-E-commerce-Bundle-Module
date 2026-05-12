<?php declare(strict_types=1);

namespace ProductBundle\Core\Content\Bundle;

use ProductBundle\Core\Content\BundleProduct\BundleProductDefinition;
use ProductBundle\Core\Content\BundleTranslation\BundleTranslationDefinition;
use Shopware\Core\Content\Product\ProductDefinition; 
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\CreatedAtField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField; 
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToOneAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\TranslatedField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\TranslationsAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\UpdatedAtField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;

class BundleDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'product_bundle';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return BundleEntity::class;
    }

    public function getCollectionClass(): string
    {
        return BundleCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new Required(), new PrimaryKey()),
            
            (new FkField('product_id', 'productId', ProductDefinition::class))->addFlags(new Required()),
            
            new TranslatedField('name'),

            new TranslationsAssociationField(BundleTranslationDefinition::class, 'product_bundle_id'),
            
            new OneToManyAssociationField('bundleProducts', BundleProductDefinition::class, 'product_bundle_id'),

            // Connection:
            new ManyToOneAssociationField('product', 'product_id', ProductDefinition::class, 'id', false),

            new CreatedAtField(),
            new UpdatedAtField(),
        ]);
    }
}