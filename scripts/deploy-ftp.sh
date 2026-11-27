#!/usr/bin/env bash
# Деплой зібраної теми на сервер по FTPS (lftp mirror).
#
# Env:
#   FTP_HOST, FTP_USER, LFTP_PASSWORD  — доступи (обов'язкові)
#   FTP_REMOTE_DIR  — явний шлях до папки теми на FTP (необов'язково)
#   SITE_DIR        — папка сайту в домашній теці (за замовч. domowy.vit-koly.pp.ua)
#   FTP_TLS         — yes (за замовч.) | no  (no — лише для локальних тестів)
# Аргумент: локальна папка з темою (за замовч. dist-theme)
set -euo pipefail

SRC="${1:-dist-theme}"
SITE_DIR="${SITE_DIR:-domowy.vit-koly.pp.ua}"
THEME_SLUG="domowy-react"
THEME_SUBPATH="wp-content/themes/$THEME_SLUG"
# Рядок у style.css, за яким ми впізнаємо «свою» тему на сервері.
THEME_MARKER="Theme Name: Domowy React"
FTP_TLS="${FTP_TLS:-yes}"

: "${FTP_HOST:?FTP_HOST не задано}"
: "${FTP_USER:?FTP_USER не задано}"
: "${LFTP_PASSWORD:?FTP_PASSWORD не задано}"
[ -f "$SRC/style.css" ] || { echo "Нема $SRC/style.css — збірка неповна" >&2; exit 1; }

if [ "$FTP_TLS" = "yes" ]; then
  TLS="set ftp:ssl-force yes; set ftp:ssl-protect-data yes; set ssl:verify-certificate yes; set ssl:check-hostname no;"
else
  TLS="set ftp:ssl-allow no;"
fi

# Кожен виклик lftp обмежений у часі, щоб завислий FTP не тримав CI годинами.
LF_TIMEOUT="${LF_TIMEOUT:-900}"
lf() {
  timeout "$LF_TIMEOUT" lftp -c "set cmd:fail-exit yes; set net:max-retries 2; set net:reconnect-interval-base 3; set net:timeout 30; set ftp:passive-mode yes; $TLS
open -u \"$FTP_USER\" --env-password \"$FTP_HOST\"
$1"
}
exists() { LF_TIMEOUT=60 lf "cd \"$1\"" > /dev/null 2>&1; }

# 0. Перевіряємо логін. Без цього збій підключення виглядав би як «порожня папка».
if ! LOGIN_OUT="$(LF_TIMEOUT=60 lf 'cls -1a /' 2>&1)"; then
  echo "::error::Не вдалося підключитися/увійти на FTP ($FTP_HOST як $FTP_USER): $(printf '%s' "$LOGIN_OUT" | tail -1)" >&2
  exit 1
fi

# Список файлів у папці (без . і ..) у змінну LISTING.
# Повертає 0 — список отримано, 2 — папки нема (550), 1 — інша помилка (мережа тощо).
list_dir() {
  local out
  if out="$(LF_TIMEOUT=60 lf "cls -1a \"$1/\"" 2>&1)"; then
    LISTING="$(printf '%s\n' "$out" | sed -E 's#/$##; s#.*/##' | grep -vE '^\.{1,2}$' | sed '/^$/d' || true)"
    return 0
  fi
  LISTING=""
  if printf '%s' "$out" | grep -qE '(^|[^0-9])550([^0-9]|$)|No such file'; then return 2; fi
  echo "::error::Не вдалося прочитати '$1/': $(printf '%s' "$out" | tail -1)" >&2
  return 1
}

# Чи лежить у папці саме наша тема (style.css з $THEME_MARKER).
is_our_theme() {
  printf '%s\n' "$LISTING" | grep -qx 'style.css' &&
    LF_TIMEOUT=60 lf "cat \"$1/style.css\"" 2>/dev/null | grep -qx "$THEME_MARKER"
}

# 1. Визначаємо папку теми на сервері.
if [ -n "${FTP_REMOTE_DIR:-}" ]; then
  TARGET="${FTP_REMOTE_DIR%/}"
elif exists "/$SITE_DIR/wp-content/themes"; then
  TARGET="/$SITE_DIR/$THEME_SUBPATH"
elif exists "/wp-content/themes"; then
  TARGET="/$THEME_SUBPATH"
else
  # FTP-акаунт обмежений самою папкою теми — корінь акаунта і є папкою теми.
  TARGET=""
fi

# 2. Запобіжники перед синхронізацією з видаленням.
#    a) шлях має закінчуватися на themes/$THEME_SLUG (або це корінь акаунта-«пісочниці»);
case "$TARGET" in
  "" | */themes/"$THEME_SLUG") ;;
  *) echo "::error::Небезпечна цільова папка: '$TARGET'" >&2; exit 1 ;;
esac
DEST="${TARGET:-/}"

#    b) папка або порожня/відсутня, або в ній уже наша тема. Чужі файли не чіпаємо ніколи.
set +e
list_dir "$TARGET"
rc=$?
set -e
if [ "$rc" = 1 ]; then exit 1; fi
if [ -n "$LISTING" ] && ! is_our_theme "$TARGET"; then
  echo "::error::У '$DEST' вже є файли, які не належать темі «${THEME_MARKER#Theme Name: }». Деплой зупинено, нічого не змінено." >&2
  echo "Вміст папки:" >&2
  printf '%s\n' "$LISTING" | head -20 | sed 's/^/  /' >&2
  exit 1
fi
echo "Деплой у: $DEST"

# 3. Спершу нові хешовані асети (без видалення), щоб manifest/PHP ніколи не посилалися на ще не завантажені файли.
if [ -d "$SRC/assets/dist/assets" ]; then
  lf "mkdir -p -f \"$TARGET/assets/dist/assets\"
mirror -R --no-perms --parallel=4 \"$SRC/assets/dist/assets\" \"$TARGET/assets/dist/assets\""
fi

# 4. Повна синхронізація: PHP, manifest, решта + видалення застарілих файлів.
lf "mkdir -p -f \"$DEST\"
mirror -R --delete --no-perms --parallel=4 --exclude-glob .hot --verbose=1 \"$SRC\" \"$DEST\""

echo "Готово."
