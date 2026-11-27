# Domowy React — WordPress-тема з React-островами

Класична PHP-тема (SEO, сумісність з плагінами) + інтерактивні React-компоненти, зібрані Vite.
При push у `main` GitHub Actions збирає тему і викладає **лише готову папку `theme/`** на сервер через rsync.

## Що всередині

| Шар    | Інструменти                                                                                                           |
| ------ | --------------------------------------------------------------------------------------------------------------------- |
| JS     | React 19, TypeScript, Vite 8, terser (мініфікація, видалення `console.*`)                                             |
| CSS    | Sass, PostCSS: postcss-preset-env + autoprefixer (за `.browserslistrc`), cssnano                                      |
| Асети  | vite-plugin-image-optimizer (sharp + svgo), gzip + brotli (vite-plugin-compression2), хеші в іменах + `manifest.json` |
| Якість | ESLint 10, Stylelint, Prettier, Vitest + Testing Library, тести PHP-хелпера                                           |
| Сервер | `theme/assets/.htaccess`: віддає готові `.br`/`.gz`, кеш на рік                                                       |

React-острови (`src/islands`): адаптивне меню, перемикач світлої/темної теми (без «спалаху»), час читання, кнопка «нагору».
Монтуються в контейнери з `header.php` / `footer.php` / `single.php`; якщо контейнера нема — пропускаються.

## Структура

```
src/            вихідники React/TS/SCSS
theme/          тема WordPress (саме вона деплоїться)
  inc/vite.php  читає manifest.json або підключає dev-сервер
  assets/dist/  результат збірки (у git не комітиться)
tests/php/      тести PHP-хелпера
```

## Локальна розробка

```bash
npm install
docker compose up -d          # WordPress на http://localhost:8080 з підключеною темою
npm run dev                   # Vite dev-сервер з HMR (тема бачить файл .hot)
```

Перший запуск WordPress — пройдіть інсталяцію в браузері або через wp-cli:

```bash
docker compose run --rm cli wp core install --url=http://localhost:8080 --title=Domowy \
  --admin_user=admin --admin_password=admin --admin_email=admin@example.com --skip-email
docker compose run --rm cli wp theme activate domowy-react
```

Команди: `npm run build` · `npm test` · `npm run test:php` · `npm run lint` · `npm run typecheck` · `npm run format`

## Деплой

Workflow `.github/workflows/deploy.yml`:

1. на кожен push / PR: `npm ci` → typecheck → lint → тести JS і PHP → build;
2. лише для `main`: `scripts/deploy-ftp.sh` синхронізує `theme/` по **FTPS** (lftp mirror) у
   `domowy.vit-koly.pp.ua/wp-content/themes/domowy-react/`:
   - спершу нові хешовані асети, потім PHP і `manifest.json`, наприкінці видаляються застарілі файли;
   - видалення можливе лише в папці `themes/domowy-react`, і лише якщо вона порожня або в ній уже ця тема
     (`Theme Name: Domowy React` у `style.css`); якщо там чужі файли — деплой зупиняється, нічого не змінюючи;
   - сусідні теми (зокрема стара `themes/domowy`) не зачіпаються;
   - з'єднання шифрується, ланцюжок сертифіката перевіряється (ім'я хоста — ні: на shared-хостингу сертифікат FTP виданий на ім'я сервера).

Секрети середовища **production** (Settings → Environments → production):

| Секрет           | Значення                                                                                    |
| ---------------- | ------------------------------------------------------------------------------------------- |
| `FTP_HOST`       | `domowy.vit-koly.pp.ua`                                                                     |
| `FTP_USER`       | логін FTP-акаунта cPanel                                                                    |
| `FTP_PASSWORD`   | пароль FTP-акаунта                                                                          |
| `FTP_REMOTE_DIR` | необов'язково: шлях до папки теми від кореня FTP-акаунта, якщо автовизначення не спрацювало |

Ручний запуск: вкладка **Actions → Build & Deploy → Run workflow**.
