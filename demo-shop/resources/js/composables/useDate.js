/**
 * Composable для работы с датами.
 * @returns {Object} Методы работы с датами.
 */
export function useDate() {
  /**
   * Форматирует дату в локальный формат.
   * @param {string} dt - Дата в ISO формате.
   * @returns {string} Отформатированная дата.
   */
  const formatDate = (dt) => dt
    ? new Date(dt).toLocaleString('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' })
    : '';

  return {
    formatDate,
  };
}
