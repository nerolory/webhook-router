<template>
  <AppLayout>
    <section class="auth-page">
      <h2>Вход</h2>
      <form @submit.prevent="submit" class="auth-form">
        <div class="form-group">
          <label>E-mail</label>
          <input v-model="form.email" type="email" required autocomplete="email" :class="{ 'input-error': form.errors.email }" />
        </div>
        <div class="form-group">
          <label>Пароль</label>
          <input v-model="form.password" type="password" required autocomplete="current-password" :class="{ 'input-error': form.errors.email }" />
        </div>
        <div v-if="form.errors.email" class="alert-error">
          {{ form.errors.email }}
        </div>
        <button type="submit" :disabled="form.processing">
          {{ form.processing ? 'Входим…' : 'Войти' }}
        </button>
        <p>Нет аккаунта? <Link href="/register">Зарегистрироваться</Link></p>
      </form>
    </section>
  </AppLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import { api } from '../../services/api.js';

/** Форма авторизации. */
const form = useForm({ email: '', password: '' });

/** Отправляет форму авторизации. */
const submit = () => api.auth.login(form.data());
</script>

<style lang="scss" scoped>
.auth-page {
  max-width: 480px;
  margin: 0 auto;
}

.auth-page h2 {
  font-size: 2rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 2rem;
  text-align: center;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;

  label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
  }
}

input {
  padding: 0.75rem 1rem;
  border: 1px solid #d1d5db;
  border-radius: 0.625rem;
  font-size: 1rem;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;

  &:focus {
    outline: none;
    border-color: #111827;
    box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.1);
  }

  &.input-error {
    border-color: #dc2626;
  }
}

.alert-error {
  padding: 0.875rem 1rem;
  background: #fef2f2;
  border: 1px solid #fca5a5;
  border-radius: 0.625rem;
  color: #dc2626;
  font-size: 0.875rem;
}

button {
  padding: 0.875rem 1.5rem;
  background: #111827;
  color: #fff;
  border: none;
  border-radius: 0.625rem;
  cursor: pointer;
  font-size: 1rem;
  font-weight: 600;
  transition: background 0.2s ease;

  &:hover:not(:disabled) {
    background: #374151;
  }

  &:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }
}

.auth-form p {
  text-align: center;
  color: #6b7280;
  font-size: 0.875rem;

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
