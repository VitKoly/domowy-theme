import { act } from 'react';
import { mountIsland } from './mount';

describe('mountIsland', () => {
  afterEach(() => {
    document.body.innerHTML = '';
  });

  it('returns false when container is missing', () => {
    expect(mountIsland('missing', <p>hi</p>)).toBe(false);
  });

  it('renders into existing container and replaces fallback', async () => {
    document.body.innerHTML = '<div id="slot"><nav>fallback</nav></div>';
    let ok = false;
    await act(async () => {
      ok = mountIsland('slot', <p>island</p>);
    });
    expect(ok).toBe(true);
    expect(document.getElementById('slot')?.textContent).toBe('island');
  });
});
