<template>
  <div class="order-card-wrapper">
    <div
      v-if="!isDeleted"
      :class="['order-card', { 'order-card--deleting': isDeleting }]"
    >
      <div class="order-card__meta">
        <div class="order-card__id">№ {{ order.id }}</div>
        <div class="order-card__date">{{ formatDate(order.created_at) }}</div>
      </div>
      <div :class="['order-card__status', 'status--' + order.status]">
        <span class="status-dot" />
        {{ statusLabel(order.status) }}
      </div>
      <div class="order-card__total">{{ formatPrice(order.total) }}</div>
      <button class="order-card__delete" @click="$emit('delete', order.id)" title="Удалить">✕</button>
    </div>
    <div v-else class="order-card order-card--deleted">
      <div class="order-card__deleted-text">Заказ удален</div>
    </div>
  </div>
</template>

<script setup>
import { formatPrice } from '../../composables/usePrice.js';
import { useDate } from '../../composables/useDate.js';
import { useOrderStatus } from '../../composables/useOrderStatus.js';

const { formatDate } = useDate();
const { statusLabel } = useOrderStatus();

/**
 * Свойства карточки заказа.
 * @typedef {Object} OrderCardProps
 * @property {Object} order - Объект заказа.
 * @property {string} order.id - ID заказа.
 * @property {string} order.status - Статус заказа.
 * @property {number} order.total - Сумма заказа.
 * @property {string} order.created_at - Дата создания.
 * @property {boolean} isDeleting - Флаг удаления.
 * @property {boolean} isDeleted - Флаг удален.
 */

/** @type {OrderCardProps} */
defineProps({
  order: { type: Object, required: true },
  isDeleting: { type: Boolean, default: false },
  isDeleted: { type: Boolean, default: false },
});

defineEmits(['delete']);
</script>

<style lang="scss" scoped>
.order-card-wrapper { min-height: 0; }

.order-card {
  display: flex;
  gap: 1.5rem;
  align-items: center;
  padding: 1rem 1.25rem;
  border: 1px solid #e5e7eb;
  border-radius: 0.75rem;
  background: #fff;
  transition: opacity 0.3s ease, transform 0.3s ease;

  &--deleting {
    opacity: 0;
    transform: scale(0.95);
  }

  &--deleted {
    opacity: 1;
    animation: fadeIn 0.3s ease forwards;
    justify-content: center;
    pointer-events: none;
  }

  &__deleted-text {
    color: #9ca3af;
    font-size: 0.875rem;
  }

  &__meta { flex: 1; }
  &__id { font-family: monospace; font-size: 0.8rem; color: #6b7280; }
  &__date { font-size: 0.75rem; color: #9ca3af; margin-top: 0.15rem; }
  &__total { font-weight: 600; }

  &__delete {
    background: none;
    border: none;
    cursor: pointer;
    color: #9ca3af;
    font-size: 1rem;
    padding: 0.25rem;
    margin-left: 0.5rem;
    &:hover { color: #ef4444; }
  }

  &__status {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.875rem;
    font-weight: 500;
  }
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.status-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  flex-shrink: 0;
}

.status--pending  { color: #b45309; .status-dot { background: #f59e0b; } }
.status--paid     { color: #166534; .status-dot { background: #22c55e; } }
.status--canceled { color: #991b1b; .status-dot { background: #ef4444; } }
.status--failed   { color: #7c2d12; .status-dot { background: #dc2626; } }
</style>
