<template>
  <AppLayout>
    <section class="catalog-page">
      <h2>Каталог</h2>
      <div class="catalog-grid">
        <ProductCard v-for="product in products" :key="product.id" :product="product" :cartMap="cartMap" />
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import AppLayout from '../../Layouts/AppLayout.vue';
import ProductCard from '../../Components/ProductCard.vue';

/**
 * Свойства страницы каталога.
 * @typedef {Object} CatalogPageProps
 * @property {Array<Object>} products - Массив товаров.
 * @property {Object<string, number>} [cartMap] - Карта количества товаров в корзине {slug: quantity}.
 */

/** @type {CatalogPageProps} */
defineProps({
  products: { type: Array,  required: true },
  cartMap:  { type: Object, default: () => ({}) },
});
</script>

<style lang="scss">
.catalog-page {
  width: 100%;
}

.catalog-page h2 {
  font-size: 2rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 2rem;
}

.catalog-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 2rem;
  width: 100%;
}
</style>
