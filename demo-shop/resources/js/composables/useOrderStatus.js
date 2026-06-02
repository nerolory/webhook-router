/**
 * Composable для работы со статусами заказов.
 * @returns {Object} Методы работы со статусами.
 */
export function useOrderStatus() {
  /**
   * Возвращает текстовое представление статуса заказа.
   * @param {string} s - Код статуса.
   * @returns {string} Текст статуса.
   */
  const statusLabel = (s) => ({
    pending:  'Ожидает оплаты',
    paid:     'Оплачен',
    canceled: 'Отменён',
    failed:   'Ошибка оплаты',
  }[s] ?? s);

  return {
    statusLabel,
  };
}
