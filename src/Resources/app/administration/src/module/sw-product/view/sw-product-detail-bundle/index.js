import template from './sw-product-detail-bundle.html.twig';

const { Component } = Shopware;
const { Criteria } = Shopware.Data;

Component.register('sw-product-detail-bundle', {
    template,

    inject: ['repositoryFactory'],

    data() {
        return {
            bundle: null,
            isLoading: false,
        };
    },

    computed: {
        columns() {
            return [
                {
                    property: 'product',
                    label: 'Product',
                },
                {
                    property: 'quantity',
                    label: 'Quantity',
                },
                {
                    property: 'actions',
                    label: '',
                },
            ];
        },

        productId() {
            return this.$route.params.id;
        },

        bundleRepository() {
            return this.repositoryFactory.create('product_bundle');
        },

        bundleProductRepository() {
            return this.repositoryFactory.create('product_bundle_assigned_products');
        },
    },

    created() {
        this.loadBundle();
    },

    methods: {
        async loadBundle() {
            this.isLoading = true;
            const criteria = new Criteria();
            
            // Main filter
            criteria.addFilter(Shopware.Data.Criteria.equals('productId', this.$route.params.id));
            
            criteria.addAssociation('bundleProducts.product');
            criteria.addAssociation('translations');

            const result = await this.bundleRepository.search(criteria, Shopware.Context.api);

            if (result.length > 0) {
                this.bundle = result.first();
            } else {
                // If no bundle exists for the product, we create a new one (not yet saved)
                this.bundle = this.bundleRepository.create(Shopware.Context.api);
                this.bundle.productId = this.$route.params.id; 
                this.bundle.bundleProducts = [];
            }
            this.isLoading = false;
        },

        addProduct(productId) {
            if (!productId) {
                return;
            }

            const newBundleProduct = this.bundleProductRepository.create(Shopware.Context.api);

            newBundleProduct.productId = productId;
            newBundleProduct.quantity = 1;

            if (!this.bundle.bundleProducts) {
                this.bundle.bundleProducts = [];
            }

            this.bundle.bundleProducts.push(newBundleProduct);
        },

        removeProduct(bundleProduct) {
            this.bundle.bundleProducts = this.bundle.bundleProducts.filter(
                (item) => item !== bundleProduct
            );
        },

        async saveBundle() {
            this.isLoading = true;

            try {
                await this.bundleRepository.save(this.bundle, Shopware.Context.api);
            } catch (error) {
                console.error(error);
            }

            this.isLoading = false;
        },
    },
});