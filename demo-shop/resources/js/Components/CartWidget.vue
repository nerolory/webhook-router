<template>
  <section class="cart-widget">
    <h3>Корзина</h3>
    <p>Товаров: {{ items.length }}</p>
    <strong>Итого: {{ formatPrice(total) }}</strong>
  </section>
</template>

<script setup>
import { formatPrice } from '../composables/usePrice.js';

/**
 * Свойства виджета корзины.
 * @typedef {Object} CartWidgetProps
 * @property {Array} items - Массив товаров в корзине.
 * @property {number} total - Общая сумма в копейках.
 */

/** @type {CartWidgetProps} */
defineProps({
  items: {
    type: Array,
    required: true,
  },
  total: {
    type: Number,
    required: true,
  },
});
</script>

<style lang="scss" scoped>
.cart-widget {
  padding: 1rem;
  border-radius: 1rem;
  background: #f9fafb;
}
</style>
