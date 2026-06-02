<template>
  <article class="product-card">
    <ProductImage :name="product.name" class="product-card__image" />
    <div class="product-card__content">
      <h3 class="product-card__title">{{ product.name }}</h3>
      <p class="product-card__description">{{ product.description }}</p>
      <div class="product-card__footer">
        <span class="product-card__price">{{ formatPrice(product.price) }}</span>

        <button v-if="qty === 0" @click="adjust(1)" :disabled="busy" class="btn-cart">
          {{ busy ? '…' : 'В корзину' }}
        </button>

        <div v-else class="counter">
          <button class="counter__btn" @click="adjust(-1)" :disabled="busy">−</button>
          <span class="counter__qty">{{ qty }}</span>
          <button class="counter__btn" @click="adjust(1)" :disabled="busy">+</button>
        </div>
      </div>
    </div>
  </article>
</template>

<script setup>
import { ref, computed } from 'vue';
import { formatPrice } from '../composables/usePrice.js';
import { api } from '../services/api.js';
import ProductImage from './ProductImage.vue';

/**
 * Свойства компонента карточки товара.
 * @typedef {Object} ProductCardProps
 * @property {Object} product - Объект товара с полями name, description, price, slug.
 * @property {Object<string, number>} [cartMap] - Карта количества товаров в корзине {slug: quantity}.
 */

/** @type {ProductCardProps} */
const props = defineProps({
  product: { type: Object, required: true },
  cartMap: { type: Object, default: () => ({}) },
});

/** Локальное количество товара для оптимистичного обновления. */
const localQty = ref(null);
/** Очередь ожидающих запросов для предотвращения race conditions. */
const pendingDeltas = ref([]);

/**
 * Вычисляемое количество товара в корзине.
 * @returns {number}
 */
const qty = computed(() =>
  localQty.value !== null ? localQty.value : (props.cartMap[props.product.slug] ?? 0)
);

/**
 * Изменяет количество товара в корзине.
 * @param {number} delta - Изменение количества (+1 или -1).
 */
const adjust = async (delta) => {
  const prev = qty.value;
  localQty.value = Math.max(0, prev + delta);
  pendingDeltas.value.push(delta);

  try {
    const data = await api.cart.adjust({ product_slug: props.product.slug, delta });
    localQty.value = data.data.quantity;
  } catch {
    localQty.value = prev;
  } finally {
    const idx = pendingDeltas.value.indexOf(delta);
    if (idx > -1) pendingDeltas.value.splice(idx, 1);
  }
};

/**
 * Флаг занятости компонента (выполняется запрос к серверу).
 * @returns {boolean}
 */
const busy = computed(() => pendingDeltas.value.length > 0);
</script>

<style lang="scss" scoped>
.product-card {
  border: 1px solid #e5e7eb;
  border-radius: 1.25rem;
  background: #fff;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  transition: box-shadow 0.2s ease, transform 0.2s ease;
  width: 100%;
  min-width: 0;

  &:hover {
    box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
  }

  &__image {
    aspect-ratio: 1;
  }

  &__content {
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    flex: 1;
  }

  &__title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    line-height: 1.4;
    margin: 0;
  }

  &__description {
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.5;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  &__footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 0.75rem;
    border-top: 1px solid #f3f4f6;
  }

  &__price {
    font-size: 1.25rem;
    font-weight: 700;
    color: #111827;
  }
}

.btn-cart {
  padding: 0.625rem 1.25rem;
  background: #111827;
  color: #fff;
  border: none;
  border-radius: 0.625rem;
  cursor: pointer;
  font-size: 0.875rem;
  font-weight: 500;
  transition: background 0.2s ease;

  &:hover:not(:disabled) {
    background: #374151;
  }

  &:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }
}

.counter {
  display: flex;
  align-items: center;
  gap: 0;
  border: 1px solid #d1d5db;
  border-radius: 0.625rem;
  overflow: hidden;

  &__btn {
    width: 36px;
    height: 36px;
    background: #f9fafb;
    border: none;
    cursor: pointer;
    font-size: 1.25rem;
    line-height: 1;
    color: #111827;
    transition: background 0.2s ease;

    &:hover:not(:disabled) {
      background: #f3f4f6;
    }

    &:disabled {
      opacity: 0.4;
      cursor: not-allowed;
    }
  }

  &__qty {
    min-width: 32px;
    text-align: center;
    font-size: 0.9rem;
    font-weight: 600;
    color: #111827;
    border-left: 1px solid #e5e7eb;
    border-right: 1px solid #e5e7eb;
    padding: 0 6px;
    line-height: 36px;
  }
}
</style>
