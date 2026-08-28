## Что сделано

- Добавлена собственная тема `migrapro-header-hero` только с шапкой и hero-блоком по Figma.
- Основное меню зарегистрировано как стандартное WordPress location `primary` и выводится через `wp_nav_menu()`.
- Всё содержимое hero, три CTA и изображение редактируются через локальную группу Advanced Custom Fields.
- Реализованы desktop, tablet и mobile layouts, доступный burger и защита от длинного контента.
- Добавлены локальные Figma-ассеты, Inter, responsive WordPress images и theme screenshot.
- Добавлены WordPress Playground blueprints, статические проверки и browser geometry QA.
- Удалены небезопасная подмена URL через `X-Forwarded-Host` и side effects при активации темы.

## Live WordPress

https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fdanyailyanih-boop%2Fmigrapro-header-hero%2Frefs%2Fheads%2Ffeature%2Fheader-hero%2Fblueprint.json%3Fv%3D2&url=%2F&mode=seamless&storage=temp&can-save=no&login=no

Playground создаёт отдельный временный WordPress latest / PHP 8.3 для каждого посетителя, устанавливает ACF и активирует тему.

Пункты меню и CTA в демо ведут на внутренний `#hero`, чтобы Playground не открывал внешний сайт в новых вкладках.

Демо-админка: `/wp-admin/`, логин `admin`, пароль `password`.

## Проверка

- `npm run check`.
- Chrome geometry: 1796, 834, 390 и 360 px.
- Контрольные desktop/mobile координаты Figma с допуском ±2 px.
- Нет horizontal overflow, включая длинный ACF-контент.
- Burger: click, outside click, Escape и возврат фокуса.
- ACF 6.8.9 активен, группа `Первый экран` отображается в редакторе главной.
- Demo-login и ACF-редактор проверены в публичном Playground; тема отдельно загружена на PHP 7.4.
- Поддельный `X-Forwarded-Host` не меняет canonical и asset URLs.

## Установка

1. Скопировать `wp-content/themes/migrapro-header-hero` в `wp-content/themes/`.
2. Установить и активировать бесплатный Advanced Custom Fields.
3. Активировать тему **MigraPro Header Hero**.
4. Назначить главную страницу в `Настройки → Чтение`.
5. Назначить меню в `Внешний вид → Меню → Основное меню`.
6. Отредактировать группу `Первый экран` на главной странице.

Локально: Node.js 22–24, затем `npm ci && npm start`; сайт — `http://127.0.0.1:8881/`.

## Отклонения от макета

- Исправлены две опечатки Figma: `гранжданство` и `Компаниями`.
- Убраны две случайные дублирующие CTA в mobile-карточке работодателей; оставлена профильная кнопка, соответствующая desktop и исходному прототипу.
- Отдельного tablet-frame нет, поэтому промежуточный layout построен адаптивно на основе desktop/mobile состояний.
- Светло-голубой текст надзаголовков карточек затемнён до основного синего ради WCAG AA контраста.
