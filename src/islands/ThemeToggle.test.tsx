import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { ThemeToggle } from './ThemeToggle';

describe('ThemeToggle', () => {
  beforeEach(() => {
    localStorage.clear();
    document.documentElement.dataset.theme = 'light';
    window.matchMedia = vi.fn().mockReturnValue({ matches: false });
  });

  it('toggles data-theme on <html>', async () => {
    render(<ThemeToggle />);
    const btn = screen.getByRole('button', { name: /темн/i });
    await userEvent.click(btn);
    expect(document.documentElement.dataset.theme).toBe('dark');
    expect(screen.getByRole('button', { name: /світл/i })).toBeInTheDocument();
  });
});
