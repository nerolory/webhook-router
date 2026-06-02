<template>
  <div class="product-image" :style="{ '--bg-color': bgColor }">
    <svg viewBox="0 0 100 100" class="product-image__svg">
      <rect x="10" y="10" width="80" height="80" rx="12" fill="currentColor" opacity="0.1" />
      <text x="50" y="55" text-anchor="middle" dominant-baseline="middle" fill="currentColor" font-size="28" font-weight="600">
        {{ initials }}
      </text>
    </svg>
  </div>
</template>

<script setup>
import { computed } from 'vue';

/**
 * Свойства изображения товара.
 * @typedef {Object} ProductImageProps
 * @property {string} name - Название товара.
 */

/** @type {ProductImageProps} */
const props = defineProps({
  name: { type: String, required: true },
});

/**
 * Генерирует аббревиатуру из названия.
 * @returns {string} Первые буквы слов.
 */
const initials = computed(() => {
  return props.name
    .split(' ')
    .slice(0, 2)
    .map(word => word.charAt(0).toUpperCase())
    .join('');
});

/**
 * Генерирует цвет на основе названия.
 * @returns {string} HSL цвет.
 */
const bgColor = computed(() => {
  const hash = props.name.split('').reduce((acc, char) => acc + char.charCodeAt(0), 0);
  const hue = hash % 360;
  return `hsl(${hue}, 70%, 95%)`;
});
</script>

<style lang="scss" scoped>
.product-image {
  width: 100%;
  aspect-ratio: 1;
  border-radius: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  background-color: var(--bg-color);

  &__svg {
    width: 100%;
    height: 100%;
    color: #374151;
  }
}
</style>
