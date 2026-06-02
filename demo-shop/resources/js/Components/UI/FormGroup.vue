<template>
  <div class="form-group">
    <label v-if="label"><slot name="label">{{ label }}</slot></label>
    <slot />
    <span v-if="error" class="error">{{ error }}</span>
  </div>
</template>

<script setup>
/**
 * Свойства группы формы.
 * @typedef {Object} FormGroupProps
 * @property {string} [label] - Метка поля.
 * @property {string} [error] - Текст ошибки.
 */

/** @type {FormGroupProps} */
defineProps({
  label: { type: String, default: '' },
  error: { type: String, default: '' },
});
</script>

<style lang="scss" scoped>
.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;

  label {
    font-size: 0.875rem;
    color: #374151;
    font-weight: 500;
  }

  input {
    padding: 0.75rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    font-size: 1rem;
    font-family: monospace;
    transition: all 0.2s;

    &:focus {
      outline: none;
      border-color: #111;
      box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
    }
  }

  .error {
    color: #dc2626;
    font-size: 0.875rem;
  }
}
</style>
