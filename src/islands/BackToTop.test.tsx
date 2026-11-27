import { act, fireEvent, render, screen } from '@testing-library/react';
import { BackToTop } from './BackToTop';

describe('BackToTop', () => {
  it('appears after scrolling and scrolls to top on click', () => {
    window.scrollTo = vi.fn();
    render(<BackToTop threshold={400} />);
    expect(screen.queryByRole('button')).not.toBeInTheDocument();
    act(() => {
      Object.defineProperty(window, 'scrollY', { value: 800, configurable: true });
      fireEvent.scroll(window);
    });
    fireEvent.click(screen.getByRole('button', { name: /нагору/i }));
    expect(window.scrollTo).toHaveBeenCalledWith(expect.objectContaining({ top: 0 }));
  });
});
