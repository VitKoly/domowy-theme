import { applyTheme, getInitialTheme, THEME_KEY } from './theme';

function mockMatchMedia(dark: boolean) {
  window.matchMedia = vi.fn().mockImplementation((q: string) => ({
    matches: dark && q.includes('dark'),
    media: q,
    addEventListener: vi.fn(),
    removeEventListener: vi.fn(),
  }));
}

describe('theme', () => {
  beforeEach(() => {
    localStorage.clear();
    delete document.documentElement.dataset.theme;
  });

  it('uses saved preference first', () => {
    mockMatchMedia(true);
    localStorage.setItem(THEME_KEY, 'light');
    expect(getInitialTheme()).toBe('light');
  });

  it('falls back to prefers-color-scheme', () => {
    mockMatchMedia(true);
    expect(getInitialTheme()).toBe('dark');
    mockMatchMedia(false);
    expect(getInitialTheme()).toBe('light');
  });

  it('ignores garbage in storage', () => {
    mockMatchMedia(false);
    localStorage.setItem(THEME_KEY, 'purple');
    expect(getInitialTheme()).toBe('light');
  });

  it('applyTheme sets data-theme and persists', () => {
    applyTheme('dark');
    expect(document.documentElement.dataset.theme).toBe('dark');
    expect(localStorage.getItem(THEME_KEY)).toBe('dark');
  });
});
