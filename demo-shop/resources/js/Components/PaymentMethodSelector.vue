<template>
  <div class="payment-selector">
    <label v-for="method in methods" :key="method.provider" class="payment-selector__item">
      <input type="radio" :value="method.provider" v-model="model" />
      <span>{{ method.label }}</span>
    </label>
  </div>
</template>

<script setup>
import { computed } from 'vue';

/**
 * Свойства селектора способа оплаты.
 * @typedef {Object} PaymentMethodSelectorProps
 * @property {Array<{provider: string, label: string}>} methods - Массив доступных способов оплаты.
 * @property {string} [modelValue] - Выбранный способ оплаты (provider).
 */

/** @type {PaymentMethodSelectorProps} */
const props = defineProps({
  methods: {
    type: Array,
    required: true,
  },
  modelValue: {
    type: String,
    default: 'fake',
  },
});

/** @type {{(event: 'update:modelValue', value: string): void}} */
const emit = defineEmits(['update:modelValue']);

/**
 * Вычисляемая модель для v-model.
 * @returns {string}
 */
const model = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
});
</script>

<style lang="scss" scoped>
.payment-selector {
  display: grid;
  gap: 0.75rem;

  &__item {
    display: flex;
    gap: 0.5rem;
    align-items: center;
  }
}
</style>
