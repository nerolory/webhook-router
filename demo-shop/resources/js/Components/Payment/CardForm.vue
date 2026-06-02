<template>
  <div class="card-form">
    <h3>Данные карты</h3>
    <FormGroup label="Номер карты">
      <input
        :value="cardNumber"
        type="text"
        placeholder="0000 0000 0000 0000"
        maxlength="19"
        autocomplete="cc-number"
        @input="formatCardNumber"
        :required="required"
      />
    </FormGroup>
    <div class="card-row">
      <FormGroup label="Срок действия">
        <input
          :value="cardExpiry"
          type="text"
          placeholder="MM/YY"
          maxlength="5"
          autocomplete="cc-exp"
          @input="formatExpiry"
          :required="required"
        />
      </FormGroup>
      <FormGroup label="CVV">
        <input
          :value="cardCvv"
          type="password"
          placeholder="•••"
          maxlength="3"
          autocomplete="cc-csc"
          @input="$emit('update:cardCvv', $event.target.value)"
          :required="required"
        />
      </FormGroup>
    </div>
    <div class="card-hint">
      Тестовые данные: <code>4242 4242 4242 4242</code> / <code>12/26</code> / <code>123</code>
    </div>
  </div>
</template>

<script setup>
import FormGroup from '../UI/FormGroup.vue';

/**
 * Свойства формы карты.
 * @typedef {Object} CardFormProps
 * @property {string} cardNumber - Номер карты.
 * @property {string} cardExpiry - Срок действия карты.
 * @property {string} cardCvv - CVV код.
 * @property {boolean} required - Обязательность полей.
 */

/** @type {CardFormProps} */
const props = defineProps({
  cardNumber: { type: String, default: '' },
  cardExpiry: { type: String, default: '' },
  cardCvv: { type: String, default: '' },
  required: { type: Boolean, default: true },
});

const emit = defineEmits(['update:cardNumber', 'update:cardExpiry', 'update:cardCvv']);

/**
 * Форматирует номер карты с пробелами каждые 4 цифры.
 * @param {Event} e - Событие ввода.
 */
const formatCardNumber = (e) => {
  let v = e.target.value.replace(/\D/g, '').slice(0, 16);
  emit('update:cardNumber', v.replace(/(.{4})/g, '$1 ').trim());
};

/**
 * Форматирует срок действия карты в формате MM/YY.
 * @param {Event} e - Событие ввода.
 */
const formatExpiry = (e) => {
  let v = e.target.value.replace(/\D/g, '').slice(0, 4);
  if (v.length >= 3) v = v.slice(0, 2) + '/' + v.slice(2);
  emit('update:cardExpiry', v);
};
</script>

<style lang="scss" scoped>
.card-form {
  border: 1px solid #e5e7eb;
  border-radius: 1rem;
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
  background: #fff;
}

.card-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.card-hint {
  font-size: 0.8rem;
  color: #6b7280;
  padding: 0.75rem;
  background: #f9fafb;
  border-radius: 0.5rem;
  border: 1px solid #e5e7eb;

  code {
    background: #f3f4f6;
    padding: 0.15rem 0.4rem;
    border-radius: 0.25rem;
    font-family: monospace;
    color: #111;
  }
}
</style>
