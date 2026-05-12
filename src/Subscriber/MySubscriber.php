<?php declare(strict_types=1);

namespace ProductBundle\Subscriber;

use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Storefront\Page\Product\ProductPageLoadedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class MySubscriber implements EventSubscriberInterface
{
    private EntityRepository $bundleRepository;
    private EntityRepository $bundleProductRepository;

    public function __construct(EntityRepository $bundleRepository, EntityRepository $bundleProductRepository) {
        $this->bundleRepository = $bundleRepository;
        $this->bundleProductRepository = $bundleProductRepository;
    }

    public static function getSubscribedEvents(): array {
        return [ProductPageLoadedEvent::class => 'onProductPageLoaded'];
    }

    public function onProductPageLoaded(ProductPageLoadedEvent $event): void
    {
        $product = $event->getPage()->getProduct();
        $context = $event->getSalesChannelContext()->getContext();

        // 1. Controller for the Master (List)
        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('productId', $product->getId()));
        $criteria->addAssociation('bundleProducts.product');
        $bundles = $this->bundleRepository->search($criteria, $context);

        // 2. Controller for the Component (Badge) 
        $compCriteria = new Criteria();
        $compCriteria->addFilter(new EqualsFilter('productId', $product->getId()));
        $compCriteria->addAssociation('bundle'); 
        
        $assignedEntries = $this->bundleProductRepository->search($compCriteria, $context);
        
        $isPartOfRealBundle = false;
        foreach ($assignedEntries as $entry) {
            if ($entry->getBundle()) {
                $isPartOfRealBundle = true;
                break;
            }
        }

        // Data
        $event->getPage()->addArrayExtension('bundle_data', [
            'is_component' => $isPartOfRealBundle,
            'has_bundles' => $bundles->getTotal() > 0,
            'bundle_list' => $bundles->getElements()
        ]);
    }
}