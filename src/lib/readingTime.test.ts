import { readingTime } from './readingTime';

describe('readingTime', () => {
  it('returns at least 1 minute for empty content', () => {
    expect(readingTime(0)).toBe(1);
  });
  it('rounds up at 200 wpm', () => {
    expect(readingTime(450)).toBe(3);
  });
  it('respects custom wpm', () => {
    expect(readingTime(300, 100)).toBe(3);
  });
  it('treats invalid input as empty', () => {
    expect(readingTime(Number.NaN)).toBe(1);
    expect(readingTime(-10)).toBe(1);
  });
});
