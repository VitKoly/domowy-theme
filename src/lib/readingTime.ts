/** Хвилини читання (округлення вгору, мінімум 1). */
export function readingTime(words: number, wpm = 200): number {
  if (!Number.isFinite(words) || words <= 0) return 1;
  return Math.max(1, Math.ceil(words / wpm));
}
