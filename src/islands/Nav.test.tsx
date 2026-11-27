import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { Nav } from './Nav';

const items = [
  { id: 1, title: 'Головна', url: '/', current: true, parent: 0 },
  { id: 2, title: 'Блог', url: '/blog', current: false, parent: 0 },
];

describe('Nav', () => {
  it('renders links and marks current', () => {
    render(<Nav items={items} />);
    expect(screen.getByRole('link', { name: 'Головна' })).toHaveAttribute('aria-current', 'page');
    expect(screen.getByRole('link', { name: 'Блог' })).not.toHaveAttribute('aria-current');
  });

  it('mobile button toggles aria-expanded', async () => {
    render(<Nav items={items} />);
    const btn = screen.getByRole('button', { name: /меню/i });
    expect(btn).toHaveAttribute('aria-expanded', 'false');
    await userEvent.click(btn);
    expect(btn).toHaveAttribute('aria-expanded', 'true');
  });

  it('closes on Escape', async () => {
    render(<Nav items={items} />);
    const btn = screen.getByRole('button', { name: /меню/i });
    await userEvent.click(btn);
    await userEvent.keyboard('{Escape}');
    expect(btn).toHaveAttribute('aria-expanded', 'false');
  });

  it('renders nothing when there are no items', () => {
    const { container } = render(<Nav items={[]} />);
    expect(container).toBeEmptyDOMElement();
  });
});
