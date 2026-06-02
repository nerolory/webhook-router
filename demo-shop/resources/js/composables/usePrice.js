/**
 * Форматтер цен в рублях.
 * @type {Intl.NumberFormat}
 */
const formatter = new Intl.NumberFormat('ru-RU', {
    style: 'currency',
    currency: 'RUB',
});

/**
 * Форматирует цену из копеек в рубли.
 *
 * @param {number|string} value - Значение в копейках.
 * @returns {string} Отформатированная строка цены в рублях.
 */
export function formatPrice(value) {
    const num = Number(value);
    return formatter.format(isFinite(num) ? num / 100 : 0);
}
