<template>
  <AppLayout>
    <section>
      <h2>{{ product.name }}</h2>
      <p>{{ product.description }}</p>
    </section>
  </AppLayout>
</template>

<script setup>
import AppLayout from '../../Layouts/AppLayout.vue';

/**
 * Свойства страницы товара.
 * @typedef {Object} ProductPageProps
 * @property {Object} product - Объект товара с полями name, description, price, slug.
 */

/** @type {ProductPageProps} */
defineProps({
  product: {
    type: Object,
    required: true,
  },
});
</script>
