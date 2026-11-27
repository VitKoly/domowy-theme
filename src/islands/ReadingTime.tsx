import { readingTime } from '../lib/readingTime';

export function ReadingTime({ words }: { words: number }) {
  return <span className="reading-time">{readingTime(words)} хв читання</span>;
}
