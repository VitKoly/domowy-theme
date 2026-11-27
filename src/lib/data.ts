export interface MenuItem {
  id: number;
  title: string;
  url: string;
  current: boolean;
  parent: number;
}

export interface DomowyData {
  siteName: string;
  homeUrl: string;
  restUrl: string;
  isSingle: boolean | string;
  menu: MenuItem[];
}

declare global {
  interface Window {
    domowyData?: Partial<DomowyData>;
  }
}

/** Дані з PHP (wp_localize_script) з безпечними значеннями за замовчуванням. */
export function getData(): DomowyData {
  const d = window.domowyData ?? {};
  return {
    siteName: d.siteName ?? '',
    homeUrl: d.homeUrl ?? '/',
    restUrl: d.restUrl ?? '/wp-json/',
    isSingle: d.isSingle === true || d.isSingle === '1',
    menu: Array.isArray(d.menu) ? d.menu : [],
  };
}
