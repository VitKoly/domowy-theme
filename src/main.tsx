import { StrictMode } from 'react';
import './styles/main.scss';
import { getData } from './lib/data';
import { mountIsland } from './lib/mount';
import { Nav } from './islands/Nav';
import { ThemeToggle } from './islands/ThemeToggle';
import { ReadingTime } from './islands/ReadingTime';
import { BackToTop } from './islands/BackToTop';

const data = getData();

if (data.menu.length > 0) {
  mountIsland(
    'domowy-nav',
    <StrictMode>
      <Nav items={data.menu} />
    </StrictMode>,
  );
}

mountIsland(
  'domowy-theme-toggle',
  <StrictMode>
    <ThemeToggle />
  </StrictMode>,
);

const rt = document.getElementById('domowy-reading-time');
if (rt) {
  mountIsland('domowy-reading-time', <ReadingTime words={Number(rt.dataset.words ?? 0)} />);
}

mountIsland(
  'domowy-back-to-top',
  <StrictMode>
    <BackToTop />
  </StrictMode>,
);
