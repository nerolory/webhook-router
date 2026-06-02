<template>
  <label class="radio-item">
    <input type="radio" :value="value" v-model="model" />
    <span><slot /></span>
  </label>
</template>

<script setup>
import { computed } from 'vue';

/**
 * Свойства radio кнопки.
 * @typedef {Object} RadioItemProps
 * @property {string} value - Значение radio кнопки.
 * @property {string} [modelValue] - Выбранное значение (v-model).
 */

/** @type {RadioItemProps} */
const props = defineProps({
  value: { type: String, required: true },
  modelValue: { type: String, default: '' },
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
.radio-item {
  display: flex;
  gap: 0.75rem;
  align-items: center;
  padding: 0.875rem 1rem;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  cursor: pointer;
  transition: all 0.2s;

  &:hover {
    border-color: #111;
    background: #f9fafb;
  }

  input[type="radio"] {
    width: 1.25rem;
    height: 1.25rem;
    cursor: pointer;
  }

  span {
    font-size: 0.95rem;
    color: #374151;
  }
}
</style>
