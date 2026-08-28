## Что сделано

- Добавлена собственная тема `northstar-hero` с шапкой и hero-блоком.
- Меню зарегистрировано как стандартное WordPress location `primary` и выводится через `wp_nav_menu()`.
- Hero редактируется через локальную ACF-группу; предусмотрен native Customizer fallback.
- Реализованы responsive desktop/tablet/mobile состояния и доступный burger-menu.
- Добавлены автоматический bootstrap главной страницы/меню, theme screenshot и локальный WordPress Playground.

## Live URL

<!-- LIVE_URL -->

Demo admin: `admin` / `password`.

## Проверка

- WordPress latest, PHP 8.3, ACF active.
- Chrome screenshots: 1440×1000, 834×1112, 390×844.
- Проверены длинный текст, containment изображения, отсутствие horizontal overflow, keyboard focus и reduced motion.
- `npm run check`.

## Установка

1. Скопировать `wp-content/themes/northstar-hero` в `wp-content/themes/`.
2. Установить и активировать Advanced Custom Fields.
3. Активировать Northstar Header Hero.
4. Назначить меню в `Appearance → Menus → Primary navigation`.
5. Отредактировать поля `Hero section` на главной странице.

Локально: Node.js 20–24, затем `npm ci && npm start`; сайт — `http://127.0.0.1:8881/`.

## Отклонения от макета

Default hero-art заменён локальной SVG-иллюстрацией, так как оригинальный asset не отдаётся через анонимный Figma API. Изображение полностью заменяемо через ACF без изменения верстки.
