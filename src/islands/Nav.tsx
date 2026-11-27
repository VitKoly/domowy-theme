import { useEffect, useId, useState } from 'react';
import type { MenuItem } from '../lib/data';

export function Nav({ items }: { items: MenuItem[] }) {
  const [open, setOpen] = useState(false);
  const listId = useId();

  useEffect(() => {
    if (!open) return;
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && setOpen(false);
    document.addEventListener('keydown', onKey);
    return () => document.removeEventListener('keydown', onKey);
  }, [open]);

  const topLevel = items.filter((i) => i.parent === 0);
  if (topLevel.length === 0) return null;

  return (
    <nav className={`site-nav__inner${open ? ' is-open' : ''}`} aria-label="Головне меню">
      <button
        type="button"
        className="site-nav__toggle"
        aria-expanded={open}
        aria-controls={listId}
        onClick={() => setOpen((v) => !v)}
      >
        <span className="site-nav__burger" aria-hidden="true" />
        <span className="visually-hidden">Меню</span>
      </button>
      <ul id={listId} className="site-nav__list">
        {topLevel.map((item) => (
          <li key={item.id}>
            <a
              href={item.url}
              aria-current={item.current ? 'page' : undefined}
              onClick={() => setOpen(false)}
            >
              {item.title}
            </a>
          </li>
        ))}
      </ul>
    </nav>
  );
}
