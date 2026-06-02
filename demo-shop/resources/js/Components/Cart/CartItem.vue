<template>
  <div class="cart-item">
    <div class="cart-item__name">{{ item.name }}</div>
    <div class="cart-item__qty">{{ item.quantity }} шт.</div>
    <div class="cart-item__price">{{ formatPrice(item.price * item.quantity) }}</div>
    <button class="cart-item__remove" @click="$emit('remove', item.product_slug)" title="Удалить">✕</button>
  </div>
</template>

<script setup>
import { formatPrice } from '../../composables/usePrice.js';

/**
 * Свойства позиции корзины.
 * @typedef {Object} CartItemProps
 * @property {Object} item - Объект позиции корзины.
 * @property {string} item.product_slug - Slug товара.
 * @property {string} item.name - Название товара.
 * @property {number} item.price - Цена в копейках.
 * @property {number} item.quantity - Количество.
 */

/** @type {CartItemProps} */
defineProps({
  item: { type: Object, required: true },
});

defineEmits(['remove']);
</script>

<style lang="scss" scoped>
.cart-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 0.875rem 1.25rem;
  border: 1px solid #e5e7eb;
  border-radius: 0.75rem;
  background: #fff;

  &__name  { flex: 1; font-weight: 500; }
  &__qty   { color: #6b7280; white-space: nowrap; }
  &__price { font-weight: 600; white-space: nowrap; }
  &__remove {
    background: none;
    border: none;
    cursor: pointer;
    color: #9ca3af;
    font-size: 1rem;
    padding: 0 0.25rem;
    &:hover { color: #dc2626; }
  }
}
</style>
