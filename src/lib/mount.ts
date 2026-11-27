import type { ReactElement } from 'react';
import { createRoot } from 'react-dom/client';

/** Монтує React-острів у контейнер з id. Якщо контейнера нема — тихо пропускає. */
export function mountIsland(id: string, element: ReactElement): boolean {
  const container = document.getElementById(id);
  if (!container) return false;
  container.replaceChildren();
  createRoot(container).render(element);
  return true;
}
