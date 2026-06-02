<template>
  <AppLayout>
    <section class="cart-page">
      <h2>Корзина</h2>

      <div v-if="!items.length" class="cart-empty">
        <p>Корзина пуста. <Link href="/">Перейти в каталог</Link></p>
      </div>

      <div v-else>
        <div class="cart-list">
          <CartItem v-for="item in items" :key="item.product_slug" :item="item" @remove="remove" />
        </div>

        <div class="cart-footer">
          <strong class="cart-total">Итого: {{ formatPrice(total) }}</strong>
          <Link href="/checkout" class="btn-checkout">Оформить заказ →</Link>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import CartItem from '../../Components/Cart/CartItem.vue';
import { api } from '../../services/api.js';
import { formatPrice } from '../../composables/usePrice.js';

/**
 * Свойства страницы корзины.
 * @typedef {Object} CartPageProps
 * @property {Array<{product_slug: string, name: string, price: number, quantity: number}>} items - Массив товаров в корзине.
 * @property {number} total - Общая сумма в копейках.
 */

/** @type {CartPageProps} */
const props = defineProps({
  items: { type: Array,  required: true },
  total: { type: Number, required: true },
});

/**
 * Удаляет товар из корзины.
 * @param {string} productId - Slug товара для удаления.
 */
const remove = (productId) => {
  api.cart.remove(productId);
};
</script>

<style lang="scss" scoped>
.cart-page h2 {
  font-size: 2rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 2rem;
}

.cart-empty {
  text-align: center;
  padding: 4rem 2rem;
  background: #f9fafb;
  border-radius: 1rem;
  color: #6b7280;
  font-size: 1.125rem;

  a {
    color: #111827;
    font-weight: 600;
    text-decoration: none;

    &:hover {
      text-decoration: underline;
    }
  }
}

.cart-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-bottom: 2rem;
}

.cart-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 2rem;
  padding: 1.5rem 2rem;
  background: #f9fafb;
  border-radius: 1rem;
  border: 1px solid #e5e7eb;
}

.cart-total {
  font-size: 1.5rem;
  font-weight: 700;
  color: #111827;
}

.btn-checkout {
  display: inline-block;
  padding: 0.875rem 2rem;
  background: #111827;
  color: #fff;
  text-decoration: none;
  border-radius: 0.625rem;
  font-size: 1rem;
  font-weight: 600;
  transition: background 0.2s ease;

  &:hover {
    background: #374151;
  }
}
</style>
