# Shopware 6 Product Bundle Extension

A custom full-stack plugin developed for Shopware 6.7 to manage and display product bundles.

## Key Features
- **Modern Tech Stack:** Built using Shopware 6.7, Vue 3, and Vite.
- **Master-Detail Admin UI:** A custom tab in the product detail page allowing admins to create multiple bundles for a single product.
- **Persistent Management:** Full CRUD operations using Shopware's DAL (Data Abstraction Layer) with persistent database deletion.
- **Dynamic Storefront:** 
  - Displays a "Bundle Product" badge for component items.
  - Displays a detailed "Included in this Bundle" list for master bundle products.
- **Multilingual Support:** Fully translatable bundle titles using translation entities.

## Technical Implementation
- **Backend:** PHP, Symfony, MySQL Migrations.
- **Frontend:** Vue.js 3, Twig templates.
- **Architecture:** Custom Entity Definitions, Event Subscribers, and Route Middleware for asynchronous component injection.