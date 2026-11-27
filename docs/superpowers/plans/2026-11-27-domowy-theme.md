# Тема domowy: план реалізації

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** WP-тема `domowy` з React-островами, оптимізованою збіркою Vite і автодеплоєм через GitHub Actions + rsync.

**Architecture:** Вихідники в `src/` (TS/React/SCSS) і `theme/` (PHP). Vite збирає асети в `theme/assets/dist/` з manifest.json. PHP-хелпер `domowy_vite_assets()` читає manifest (або підключає dev-сервер, якщо існує файл `theme/assets/dist/.hot`). CI деплоїть лише вміст `theme/`.

**Tech Stack:** Node 24, Vite 7, React 19, TypeScript, Sass, PostCSS (postcss-preset-env, autoprefixer, cssnano), terser, vite-plugin-image-optimizer + sharp/svgo, vite-plugin-compression2, Vitest + Testing Library, ESLint 9 (flat), Prettier, Stylelint, PHP 8 (`php -l`).

**Spec:** `docs/superpowers/specs/2026-11-27-domowy-theme-design.md`

## Global Constraints
- Шлях на сервері: `/home/vitkolyp/domowy.vit-koly.pp.ua/wp-content/themes/domowy/`
- Секрети: `SSH_HOST`, `SSH_USER`, `SSH_PORT`, `SSH_PRIVATE_KEY`
- Remote: `git@github-vitkoly:VitKoly/domowy-theme.git`, гілка `main`; git user локально (не global).
- Text domain: `domowy`; JS-глобал: `window.domowyData = { siteName, homeUrl, restUrl, isSingle }`.
- В репо не комітити `node_modules/`, `theme/assets/dist/`.

## Review Focus
- Нема manifest.json (збірку не запускали) → тема не падає з fatal, лише не підключає асети + `error_log`.
- Нема контейнера острова на сторінці → mount тихо пропускає його.
- Порожній/дуже короткий контент → час читання показує мінімум «1 хв».
- Користувач без збереженого вибору теми → береться `prefers-color-scheme`; вибір зберігається в localStorage, без «спалаху» (inline-скрипт у `<head>`).
- rsync `--delete` не має чіпати нічого поза папкою `domowy/`.

---

### Task 1: Каркас проєкту і збірка
**Files:** Create `package.json`, `vite.config.ts`, `tsconfig.json`, `postcss.config.js`, `.browserslistrc`, `eslint.config.js`, `.prettierrc`, `.stylelintrc.json`, `.gitignore`, `.editorconfig`, `src/main.tsx`, `src/styles/main.scss`
**Produces:** `npm run dev|build|lint|test|typecheck`; вихід `theme/assets/dist/.vite/manifest.json` з entry `src/main.tsx`.
- [ ] `git init -b main`, локальні user.name/email, remote.
- [ ] Встановити залежності, налаштувати Vite: `base: './'`, `build.outDir: 'theme/assets/dist'`, `manifest: true`, terser, imageOptimizer, compression (gzip + brotliCompress); dev-сервер пише/видаляє `.hot`.
- [ ] `npm run build` → manifest існує, є `.gz` і `.br`. Commit.

### Task 2: PHP-тема
**Files:** `theme/style.css`, `functions.php`, `inc/vite.php`, `inc/setup.php`, `header.php`, `footer.php`, `index.php`, `single.php`, `page.php`, `404.php`, `template-parts/card.php`, `screenshot.png`
**Produces:** `domowy_vite_assets(string $entry = 'src/main.tsx'): void`; контейнери `#domowy-nav`, `#domowy-theme-toggle`, `#domowy-reading-time[data-words]`, `#domowy-back-to-top`.
- [ ] Реалізувати; `php -l` на всіх файлах — без помилок. Без manifest — без fatal (Review Focus). Commit.

### Task 3: React-острови (TDD)
**Files:** `src/islands/{Nav,ThemeToggle,ReadingTime,BackToTop}.tsx`, `src/lib/{mount.ts,readingTime.ts,theme.ts}`, тести `src/**/*.test.ts(x)`
**Interfaces:** `readingTime(words: number, wpm = 200): number` (мін. 1); `mountIsland(id: string, el: ReactElement): boolean`; `getInitialTheme(): 'light'|'dark'`, `applyTheme(t)`.
- [ ] Тести: `readingTime(0)===1`, `readingTime(450)===3`; `mountIsland('missing')===false`; `getInitialTheme` поважає localStorage, далі matchMedia; ThemeToggle перемикає `data-theme` на `<html>`.
- [ ] Реалізувати, `npm test` зелений. Commit.

### Task 4: Оформлення
**Files:** `src/styles/{_tokens,_base,_layout,_header,_cards,_post,_footer}.scss`
- [ ] CSS-змінні для light/dark (`[data-theme=dark]`), адаптивна сітка карток, типографіка. `npm run lint` (stylelint) зелений, build ок. Commit.

### Task 5: CI/CD і README
**Files:** `.github/workflows/deploy.yml`, `README.md`
- [ ] Job: checkout → setup-node 24 (cache npm) → `npm ci` → lint/typecheck/test → build → setup ssh key → `rsync -az --delete --exclude='.hot' theme/ $USER@$HOST:<шлях>`; також `workflow_dispatch`.
- [ ] README: локальна розробка, секрети, як підключити дев-WP. Push у `main`, перевірити запуск Actions.
