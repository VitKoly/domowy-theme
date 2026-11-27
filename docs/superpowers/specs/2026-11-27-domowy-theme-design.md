# Тема WordPress «domowy» на React — дизайн

## Мета
Протестувати повний цикл: WP-тема з React-фронтендом → сучасна збірка з оптимізаціями → автодеплой зібраної теми через GitHub Actions на сервер.

## Підходи
- **Класична PHP-тема + React-острови (обрано)** — WP рендерить HTML (SEO, сумісність з плагінами), React монтується в окремі контейнери.
- Headless (React SPA + WP REST API) — відкинуто: інша архітектура, потрібен окремий хостинг фронту, гірше SEO без SSR.
- Block-тема з кастомними Gutenberg-блоками — відкинуто: виходить за рамки «базового оформлення».

## Рішення
- Тема `domowy`: header/footer/index/single/page/404/functions.php.
- React 19 + TypeScript, острови: меню (мобільне), перемикач теми, час читання, кнопка «нагору».
- Дані PHP→React через `wp_localize_script` (window.domowyData).
- Vite: SCSS, PostCSS (postcss-preset-env + autoprefixer, cssnano), terser, vite-plugin-image-optimizer, vite-plugin-compression (gzip+brotli), manifest.json з хешами; PHP-хелпер читає manifest; dev-режим з HMR.
- ESLint, Prettier, Stylelint, browserslist.
- Оформлення: CSS-змінні, світла/темна тема, адаптивна сітка, картки записів.
- Деплой: GitHub Actions на push у `main`: npm ci → lint → build → rsync по SSH у `/home/vitkolyp/domowy.vit-koly.pp.ua/wp-content/themes/domowy/`. Секрети: `SSH_HOST`, `SSH_USER`, `SSH_PORT`, `SSH_PRIVATE_KEY`.
- Репозиторій: `VitKoly/domowy-theme`, push через SSH-alias `github-vitkoly`.

## Не входить
Headless, Gutenberg-блоки, WooCommerce.
