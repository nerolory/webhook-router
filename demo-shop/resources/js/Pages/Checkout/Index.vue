<template>
  <AppLayout>
    <section class="checkout-page">
      <h2>Оформление заказа</h2>

      <div v-if="total === 0" class="empty-cart">
        <p>Ваша корзина пуста. <Link href="/">Перейти в каталог</Link></p>
      </div>

      <form v-else @submit.prevent="submit" class="checkout-form">
        <p class="checkout-total">Итого: <strong>{{ formatPrice(total) }}</strong></p>

        <div class="checkout-methods">
          <h3>Способ оплаты</h3>
          <PaymentMethodSelector :methods="paymentMethods" v-model="selectedMethod" />
        </div>

        <div class="checkout-confirm-method">
          <h3>Способ подтверждения</h3>
          <RadioItem value="redirect" v-model="selectedConfirmMethod">Перенаправление на провайдер</RadioItem>
          <RadioItem value="qr" v-model="selectedConfirmMethod">QR-код</RadioItem>
        </div>

        <CardForm
          v-if="selectedConfirmMethod === 'redirect'"
          v-model:cardNumber="cardNumber"
          v-model:cardExpiry="cardExpiry"
          v-model:cardCvv="cardCvv"
          :required="true"
        />

        <button type="submit" :disabled="form.processing || !cardValid" class="btn-order">
          {{ form.processing ? 'Обрабатываем платёж…' : 'Оплатить ' + formatPrice(total) }}
        </button>

        <div v-if="form.errors.payment_provider" class="alert-error">{{ form.errors.payment_provider }}</div>
      </form>
    </section>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { formatPrice } from '../../composables/usePrice.js';
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import PaymentMethodSelector from '../../Components/PaymentMethodSelector.vue';
import RadioItem from '../../Components/UI/RadioItem.vue';
import CardForm from '../../Components/Payment/CardForm.vue';
import { api } from '../../services/api.js';

/**
 * Свойства страницы оформления заказа.
 * @typedef {Object} CheckoutPageProps
 * @property {number} total - Общая сумма в копейках.
 * @property {Array<{provider: string, label: string}>} paymentMethods - Массив доступных способов оплаты.
 */

/** @type {CheckoutPageProps} */
const props = defineProps({
  total:          { type: Number, required: true },
  paymentMethods: { type: Array,  required: true },
});

/** Выбранный способ оплаты. */
const selectedMethod = ref(props.paymentMethods[0]?.provider ?? 'fake');
/** Выбранный способ подтверждения (redirect или qr). */
const selectedConfirmMethod = ref('redirect');

/** Номер карты. */
const cardNumber = ref('');
/** Срок действия карты. */
const cardExpiry = ref('');
/** CVV код карты. */
const cardCvv    = ref('');

/**
 * Проверяет валидность данных карты.
 * @returns {boolean}
 */
const cardValid = computed(() =>
  selectedConfirmMethod.value === 'qr' ||
  (cardNumber.value.replace(/\s/g, '').length === 16 &&
  cardExpiry.value.length === 5 &&
  cardCvv.value.length === 3)
);

/** Форма оформления заказа. */
const form = useForm({ payment_provider: '', method: '' });

/** Отправляет форму оформления заказа. */
const submit = () => {
  api.checkout.process({
    payment_provider: selectedMethod.value,
    method: selectedConfirmMethod.value,
  });
};
</script>

<style lang="scss" scoped>
.checkout-page h2 {
  font-size: 2rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 2rem;
}

.checkout-form {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.checkout-total {
  font-size: 1.5rem;
  padding: 1.5rem 2rem;
  background: #f9fafb;
  border-radius: 1rem;
  border: 1px solid #e5e7eb;
  color: #111827;

  strong {
    font-weight: 700;
  }
}

.checkout-methods,
.checkout-confirm-method {
  h3 {
    margin-bottom: 1rem;
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
  }
}

.checkout-methods,
.checkout-confirm-method {
  display: grid;
  gap: 0.875rem;
}

.btn-order {
  padding: 1rem 2rem;
  background: #111827;
  color: #fff;
  border: none;
  border-radius: 0.75rem;
  font-size: 1rem;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.2s;

  &:hover:not(:disabled) {
    background: #374151;
    transform: translateY(-1px);
  }

  &:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }
}

.alert-error {
  padding: 1rem 1.5rem;
  background: #fef2f2;
  border: 1px solid #fca5a5;
  border-radius: 0.75rem;
  color: #dc2626;
  font-size: 0.9rem;
}

.empty-cart {
  color: #6b7280;
  padding: 4rem 2rem;
  text-align: center;
  background: #f9fafb;
  border-radius: 1rem;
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
