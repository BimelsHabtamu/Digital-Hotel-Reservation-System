/**
 * Format a number as Ethiopian Birr (ETB)
 * e.g. 1500 → "ETB 1,500.00"
 */
export function formatETB(amount) {
  const num = parseFloat(amount) || 0
  return 'ETB ' + num.toLocaleString('en-ET', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
}
