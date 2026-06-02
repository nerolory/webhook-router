import { router } from '@inertiajs/vue3';

/**
 * Централизованный сервис для API запросов.
 * Предотвращает дублирование кода запросов.
 */
export const api = {
  /**
   * Аутентификация.
   */
  auth: {
    /**
     * Вход пользователя.
     * @param {Object} credentials - Данные для входа.
     * @param {string} credentials.email - Email пользователя.
     * @param {string} credentials.password - Пароль пользователя.
     * @param {boolean} [credentials.remember] - Запомнить пользователя.
     */
    login(credentials) {
      return router.post('/login', credentials);
    },

    /**
     * Регистрация пользователя.
     * @param {Object} data - Данные регистрации.
     * @param {string} data.name - Имя пользователя.
     * @param {string} data.email - Email пользователя.
     * @param {string} data.password - Пароль.
     * @param {string} data.password_confirmation - Подтверждение пароля.
     */
    register(data) {
      return router.post('/register', data);
    },

    /**
     * Выход пользователя.
     */
    logout() {
      return router.post('/logout');
    },
  },

  /**
   * Корзина.
   */
  cart: {
    /**
     * Удаляет товар из корзины.
     * @param {string} productId - Slug товара.
     * @param {Object} [options] - Дополнительные опции.
     */
    remove(productId, options = {}) {
      return router.post(`/cart/${productId}`, { _method: 'DELETE' }, {
        preserveScroll: true,
        ...options,
      });
    },

    /**
     * Изменяет количество товара в корзине.
     * @param {Object} data - Данные для изменения.
     * @param {string} data.product_slug - Slug товара.
     * @param {number} data.delta - Изменение количества.
     */
    async adjust(data) {
      const res = await fetch('/api/cart/adjust', {
        method: 'POST',
        redirect: 'error',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
        },
        body: JSON.stringify(data),
      });

      if (!res.ok) {
        throw new Error('Failed to adjust cart');
      }

      return res.json();
    },
  },

  /**
   * Заказы.
   */
  orders: {
    /**
     * Удаляет заказ.
     * @param {string} orderId - ID заказа.
     * @param {Object} [options] - Дополнительные опции.
     */
    delete(orderId, options = {}) {
      return router.post(`/orders/${orderId}`, { _method: 'DELETE' }, {
        preserveScroll: true,
        ...options,
      });
    },
  },

  /**
   * Оформление заказа.
   */
  checkout: {
    /**
     * Оформляет заказ.
     * @param {Object} data - Данные заказа.
     * @param {string} data.payment_provider - Провайдер оплаты.
     * @param {string} data.method - Способ подтверждения.
     */
    process(data) {
      return router.post('/checkout', data);
    },
  },
};
