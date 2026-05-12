import templateOverride from './page/sw-product-detail/sw-product-detail.html.twig';
import templateBundleContent from './view/sw-product-detail-bundle/sw-product-detail-bundle.html.twig';

const { Component, Module, Data: { Criteria } } = Shopware;

// 1. CONTENT COMPONENT
Component.register('sw-product-detail-bundle', {
    template: templateBundleContent,
    inject: ['repositoryFactory'],
    data() {
        return {
            bundles: [],
            newBundleName: '',
            isLoading: false,
            selectedBundle: null,
            showAssignModal: false,
            modalProductId: null,
            modalQuantity: 1,
            activeBundleForAssign: null
        };
    },
    computed: {
        bundleRepository() { return this.repositoryFactory.create('product_bundle'); },
        assignedRepository() { return this.repositoryFactory.create('product_bundle_assigned_products'); },
        
        bundleColumns() { 
            return [
                { property: 'name', label: 'Bundle Title', primary: true },
                { property: 'actions', label: 'Actions', align: 'right', width: '100px' } 
            ]; 
        },

        assignedColumns() { 
            return [
                { property: 'product.name', label: 'Product' },
                { property: 'quantity', label: 'Qty' },
                { property: 'actions', label: 'Actions', align: 'right', width: '100px' } 
            ]; 
        }
    },
    created() { this.loadBundles(); },
    methods: {
        async loadBundles() {
            this.isLoading = true;
            const criteria = new Criteria();
            criteria.addFilter(Criteria.equals('productId', this.$route.params.id));
            criteria.addAssociation('bundleProducts.product');
            this.bundles = await this.bundleRepository.search(criteria, Shopware.Context.api);
            if (this.selectedBundle) {
                this.selectedBundle = this.bundles.get(this.selectedBundle.id);
            }
            this.isLoading = false;
        },
        async createBundle() {
            if (!this.newBundleName) return;
            const newBundle = this.bundleRepository.create(Shopware.Context.api);
            newBundle.name = this.newBundleName;
            newBundle.productId = this.$route.params.id;
            await this.bundleRepository.save(newBundle, Shopware.Context.api);
            this.newBundleName = '';
            await this.loadBundles();
        },
        async deleteBundle(bundle) {
            await this.bundleRepository.delete(bundle.id, Shopware.Context.api);
            if (this.selectedBundle?.id === bundle.id) this.selectedBundle = null;
            await this.loadBundles();
        },
        viewBundle(bundle) { this.selectedBundle = bundle; },
        openAssignModal(bundle) {
            this.activeBundleForAssign = bundle;
            this.modalProductId = null;
            this.modalQuantity = 1;
            this.showAssignModal = true;
        },
        async assignProduct() {
            const assignment = this.assignedRepository.create(Shopware.Context.api);
            assignment.productBundleId = this.activeBundleForAssign.id;
            assignment.productId = this.modalProductId;
            assignment.quantity = this.modalQuantity;
            await this.assignedRepository.save(assignment, Shopware.Context.api);
            this.showAssignModal = false;
            await this.loadBundles();
        },
        async removeProduct(item) {
            await this.assignedRepository.delete(item.id, Shopware.Context.api);
            await this.loadBundles();
        }
    }
});

// 2. OVERRIDE
Component.override('sw-product-detail', {
    template: templateOverride
});

// 3. MODULE
Module.register('product-bundle-task-v5', {
    routeMiddleware(next, currentRoute) {
        if (currentRoute.name === 'sw.product.detail') {
            currentRoute.children.push({
                name: 'sw.product.detail.bundle',
                path: '/sw/product/detail/:id/bundle',
                component: 'sw-product-detail-bundle',
                meta: { parentPath: 'sw.product.index' }
            });
        }
        next(currentRoute);
    }
});