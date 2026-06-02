<template>
  <AppLayout>
    <section class="orders-page">
      <h2>Мои заказы</h2>

      <div v-if="flash?.order" class="order-success">
        Заказ оформлен! Ожидаем подтверждения от банка…
      </div>

      <p v-if="!localOrders.length" class="empty">Заказов пока нет. <Link href="/">В каталог</Link></p>

      <div v-else class="orders-list">
        <OrderCard
          v-for="order in localOrders"
          :key="order.id"
          :order="order"
          :is-deleting="deletingOrders.has(order.id)"
          :is-deleted="deletedOrders.has(order.id)"
          @delete="deleteOrder"
        />
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import OrderCard from '../../Components/Order/OrderCard.vue';
import { api } from '../../services/api.js';

/**
 * Свойства страницы заказов.
 * @typedef {Object} OrdersPageProps
 * @property {Array<Object>} orders - Массив заказов.
 */

/** @type {OrdersPageProps} */
const props = defineProps({
  orders: { type: Array, required: true },
});

/** Flash сообщения из Inertia. */
const flash = computed(() => usePage().props.flash ?? null);

/** Массив ID заказов в процессе удаления. */
const deletingOrders = ref(new Set());
/** Массив ID удаленных заказов. */
const deletedOrders = ref(new Set());

/** Локальная копия заказов для SSE обновлений. */
const localOrders = ref([...props.orders]);

/**
 * Проверяет наличие заказов в статусе pending.
 * @returns {boolean}
 */
const hasPending = computed(() => localOrders.value.some(o => o.status === 'pending'));

/** SSE соединение для обновления заказов. */
let eventSource = null;

/** Запускает SSE соединение для обновления заказов. */
const startSSE = () => {
  if (eventSource) return;
  eventSource = new EventSource('/orders/stream');

  eventSource.onmessage = (event) => {
    const data = JSON.parse(event.data);
    localOrders.value = data;
  };

  eventSource.onerror = () => {
    eventSource.close();
    eventSource = null;
  };
};

/** Останавливает SSE соединение. */
const stopSSE = () => {
  if (eventSource) {
    eventSource.close();
    eventSource = null;
  }
};

/**
 * Удаляет заказ с анимацией.
 * @param {string} id - ID заказа.
 */
const deleteOrder = (id) => {
  deletingOrders.value.add(id);

  setTimeout(() => {
    deletedOrders.value.add(id);
    deletingOrders.value.delete(id);

    api.orders.delete(id, {
      onError: () => {
        deletedOrders.value.delete(id);
      },
    });
  }, 300);
};

onMounted(() => { if (hasPending.value) startSSE(); });
onUnmounted(stopSSE);
</script>

<style lang="scss" scoped>
.orders-page h2 {
  font-size: 2rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 2rem;
}

.order-success {
  padding: 1rem 1.5rem;
  background: #fffbeb;
  border: 1px solid #fcd34d;
  border-radius: 0.75rem;
  color: #92400e;
  margin-bottom: 2rem;
  font-size: 1rem;
  font-weight: 500;
}

.orders-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.empty {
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
</style>
