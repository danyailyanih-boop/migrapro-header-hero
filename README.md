# Header + Hero — WordPress test task

Собственная WordPress-тема с шапкой и hero-блоком по [макету Figma](https://www.figma.com/design/2aKvfC0KEnXkQKVMKRX4w7/Untitled?node-id=0-1&p=f&t=ipSJalxDnpHW7bNQ-0). Без page builder, готовых тем, React и Vue.

> Вся реализация находится в ветке `feature/header-hero`; ветка `main` содержит только стартовую заготовку.

## Что реализовано

- семантические `header`, `nav`, `main` и hero-section;
- меню через стандартный `wp_nav_menu()` и location `primary`;
- ACF-поля для eyebrow, заголовка, текста, CTA и изображения;
- fallback на WordPress Customizer, если ACF временно не установлен;
- автоматическое создание страницы `Home` и стартового WP-меню при активации темы;
- desktop, tablet и mobile layouts;
- доступный burger: `aria-expanded`, Escape, click outside, возврат фокуса;
- `:focus-visible`, touch targets от 44 px и `prefers-reduced-motion`;
- защита верстки от длинного текста и изображений нестандартных пропорций;
- чистые PHP/HTML/CSS/JS без сборщика.

## Live demo

<!-- LIVE_URL_START -->
Запускается через временный preview tunnel; актуальная ссылка указывается в PR.
<!-- LIVE_URL_END -->

Локальный demo-доступ: `admin` / `password`.

## Быстрый локальный запуск

Требования: Node.js 20–24 и npm.

```bash
npm ci
npm start
```

Откройте <http://127.0.0.1:8881/>. WordPress Playground автоматически монтирует и активирует тему. На чистом сайте тема создаст `Home`, назначит её главной и зарегистрирует стартовое меню.

Админка: <http://127.0.0.1:8881/wp-admin/> — `admin` / `password`.

Для приоритетного ACF-режима установите бесплатный плагин **Advanced Custom Fields** через `Plugins → Add New`, затем активируйте его. Без ACF те же основные значения доступны в `Appearance → Customize → Hero section`.

## Установка в существующий WordPress

1. Скопируйте `wp-content/themes/northstar-hero` в `wp-content/themes/` целевого сайта.
2. Установите и активируйте **Advanced Custom Fields**.
3. Активируйте тему **Northstar Header Hero** в `Appearance → Themes`.
4. Проверьте страницу `Home`, созданную темой, либо назначьте нужную страницу в `Settings → Reading`.
5. Откройте `Appearance → Menus`, создайте/отредактируйте меню и назначьте его в location **Primary navigation**.
6. Откройте главную страницу в редакторе и заполните группу **Hero section**.

## Редактирование hero

На главной странице доступны поля:

- `Hero eyebrow`;
- `Hero title`;
- `Hero text`;
- `Button label`;
- `Button URL`;
- `Hero image`.

Все значения экранируются WordPress-функциями. Изображение выводится через attachment ID и адаптивный `wp_get_attachment_image()`; если изображение не задано, используется локальная SVG-иллюстрация.

## Проверки

```bash
npm run check
```

Дополнительно выполнены:

- live-render в WordPress latest / PHP 8.3;
- проверка ACF-полей в редакторе страницы;
- анонимные screenshots: 1440×1000, 834×1112 и 390×844;
- визуальная проверка desktop/tablet/mobile без overlap и горизонтального overflow;
- проверка открытого/закрытого mobile navigation по клавиатурному сценарию.

## Browser support

Разметка и стили используют стандартные API, поддерживаемые актуальными Chrome, Firefox и Safari. Реальный smoke-test выполнен в Chrome; Firefox/Safari проверены статически по используемым CSS/DOM API.

## Структура

```text
wp-content/themes/northstar-hero/
├── assets/
│   ├── css/main.css
│   ├── images/hero-visual.svg
│   └── js/navigation.js
├── inc/
│   ├── acf-fields.php
│   └── customizer.php
├── front-page.php
├── functions.php
├── header.php
├── footer.php
├── index.php
├── screenshot.png
└── style.css
```

## Известное отклонение

Оригинальный hero-art из Figma недоступен для полноценного экспорта через анонимный API, поэтому default-state использует близкую по композиции локальную SVG-иллюстрацию. Через ACF она заменяется штатным изображением без изменения шаблона или CSS.
