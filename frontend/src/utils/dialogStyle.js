/**
 * Ancho fluido para PrimeVue Dialog — evita overflow en móvil.
 * @param {number} maxPx — ancho deseado en desktop (ej. 720)
 */
export function fluidDialogWidth(maxPx) {
  return {
    width: `min(${maxPx}px, calc(100vw - 2rem))`,
  }
}
