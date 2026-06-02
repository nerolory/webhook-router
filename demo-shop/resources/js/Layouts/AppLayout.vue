<template>
  <div class="layout-shell">
    <header class="layout-header">
      <div class="layout-header__inner">
        <Link href="/" class="layout-logo">Demo Shop</Link>
        <nav class="layout-nav">
          <Link href="/">Каталог</Link>
          <Link href="/cart">Корзина</Link>
          <template v-if="auth.user">
            <Link href="/orders">Заказы</Link>
            <Link href="/checkout">Оформить</Link>
            <span class="layout-nav__username">{{ auth.user.name }}</span>
            <form method="POST" action="/logout" @submit.prevent="logout">
              <button type="submit">Выйти</button>
            </form>
          </template>
          <template v-else>
            <Link href="/login">Войти</Link>
            <Link href="/register">Регистрация</Link>
          </template>
        </nav>
      </div>
    </header>
    <main class="layout-content">
      <slot />
    </main>
    <footer class="layout-footer">
      <div class="layout-footer__inner">
        <p class="layout-footer__copyright">© 2026 Demo Shop. Все права защищены.</p>
        <a href="mailto:a.borisov.dojo@gmail.com" class="layout-footer__email">a.borisov.dojo@gmail.com</a>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { api } from '../services/api.js';
import { formatPrice } from '../composables/usePrice.js';

/** Текущая страница Inertia. */
const page = usePage();
/** Данные аутентификации пользователя. */
const auth = computed(() => page.props.auth ?? { user: null });

/** Выполняет выход из системы. */
const logout = () => api.auth.logout();
</script>

<style lang="scss" scoped>
.layout-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 50%, #f0f4f8 100%);
}

.layout-logo {
  font-size: 1.5rem;
  font-weight: 800;
  text-decoration: none;
  color: #f8fafc;
  letter-spacing: -0.025em;
}

.layout-header {
  background: #1e293b;
  border-bottom: 1px solid #334155;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);

  &__inner {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
  }
}

.layout-nav {
  display: flex;
  align-items: center;
  gap: 0.5rem;

  a {
    text-decoration: none;
    color: #cbd5e1;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    transition: all 0.2s ease;

    &:hover {
      color: #f8fafc;
      background: rgba(255, 255, 255, 0.1);
    }
  }

  button {
    background: none;
    border: none;
    cursor: pointer;
    color: #cbd5e1;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    transition: all 0.2s ease;

    &:hover {
      color: #f8fafc;
      background: rgba(255, 255, 255, 0.1);
    }
  }

  &__username {
    color: #94a3b8;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 0.5rem 1rem;
  }
}

.layout-content {
  width: 100%;
  max-width: 1400px;
  margin: 0 auto;
  padding: 2rem 1.5rem;
  flex: 1;
  background: rgba(255, 255, 255, 0.7);
  border-radius: 1rem;
  margin-top: 2rem;
  margin-bottom: 2rem;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.layout-footer {
  background: #1e293b;
  border-top: 1px solid #334155;
  padding: 2rem 1.5rem;

  &__inner {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
  }

  &__copyright {
    color: #94a3b8;
    font-size: 0.875rem;
    margin: 0;
  }

  &__email {
    color: #cbd5e1;
    text-decoration: none;
    font-size: 0.875rem;
    transition: color 0.2s ease;

    &:hover {
      color: #f8fafc;
    }
  }
}
</style>
