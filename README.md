# MigraPro Header + Hero — WordPress test task

Собственная классическая WordPress-тема с шапкой и первым экраном по [макету Figma](https://www.figma.com/design/2aKvfC0KEnXkQKVMKRX4w7/Untitled?node-id=0-1&p=f&t=ipSJalxDnpHW7bNQ-0). Без готовой темы, page builder, React и Vue.

> Реализация находится в ветке `feature/header-hero`. В `main` оставлена только стартовая заготовка, разработка в неё напрямую не велась.

## Live WordPress

[Открыть живое демо в WordPress Playground](https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fdanyailyanih-boop%2Fmigrapro-header-hero%2Frefs%2Fheads%2Ffeature%2Fheader-hero%2Fblueprint.json%3Fv%3D2&url=%2F&mode=seamless&storage=temp&can-save=no&login=no)

Playground запускает настоящий WordPress latest / PHP 8.3 в браузере, устанавливает ACF, активирует тему и создаёт стандартное WP-меню. В демо пункты меню и CTA ведут на внутренний `#hero`, поэтому не открывают внешние вкладки; реальные URL задаются через меню WordPress и ACF. Экземпляр изолирован для каждого посетителя и не сохраняется после закрытия вкладки.

Демо-админка: добавьте `/wp-admin/` к адресу сайта внутри Playground. Логин `admin`, пароль `password`.

## Что реализовано

- точная desktop-композиция по frame `Вариант 3!` и mobile-композиция 360 px;
- шапка из двух рядов на desktop и phone/burger-состояние на планшете и мобильном;
- меню зарегистрировано как location `primary` и выводится только через `wp_nav_menu()`;
- всё содержимое hero, ссылки кнопок и изображение редактируются через локальную группу ACF;
- адаптивное изображение из медиатеки через `wp_get_attachment_image()`, `srcset` и `sizes`;
- локальные логотип, hero-фото и Inter, без критической зависимости от внешнего CDN;
- защита от длинных заголовков, текстов, URL и подписей кнопок без наложений и horizontal overflow;
- доступный burger: `aria-expanded`, Escape, click outside, возврат фокуса;
- семантические `header`, `nav`, `main`, `section`, `article`, `aside` и один `h1`;
- skip-link, `:focus-visible`, reduced motion и touch targets 40–48 px;
- чистые PHP, HTML, CSS и JavaScript без сборщика.

## Установка темы

1. Скопируйте `wp-content/themes/migrapro-header-hero` в `wp-content/themes/` целевого WordPress.
2. Установите и активируйте бесплатный плагин **Advanced Custom Fields**.
3. Активируйте тему **MigraPro Header Hero** в `Внешний вид → Темы`.
4. Создайте или выберите главную страницу в `Настройки → Чтение`.
5. Создайте меню в `Внешний вид → Меню` и назначьте location **Основное меню**.
6. Откройте главную страницу и заполните группу ACF **Первый экран**.

Тема намеренно не создаёт страницы и меню при активации, чтобы не менять содержимое существующего сайта. Демо-контент создаётся только отдельным Playground blueprint.

## Поля ACF

- заголовок, описание и подводка;
- изображение hero;
- надзаголовок, заголовок и текст каждой карточки;
- подписи и URL трёх кнопок;
- подписи офисов и региона работы.

Пустые значения сохраняются как пустые: редактор может скрыть необязательный текст или CTA, очистив соответствующие поля. Если заголовок очищен, шаблон безопасно использует название главной страницы, чтобы не выводить пустой `h1`.

## Локальный запуск

Требования: Node.js 22–24 и npm.

```bash
npm ci
npm start
```

Сайт: <http://127.0.0.1:8881/>. Blueprint автоматически установит ACF, активирует тему, создаст главную страницу и стандартное меню. Админка: <http://127.0.0.1:8881/wp-admin/> — `admin` / `password`.

## Проверки

```bash
npm run check
npm run qa:browser
npm run qa:live
```

`npm run check` проверяет структуру темы, ACF-поля, использование WP Menu API, responsive image API и отсутствие небезопасных side effects при активации.

`npm run qa:browser` подключается к Chrome DevTools на порту `9223` и проверяет:

- контрольные координаты Figma на 1796 и 360 px с допуском ±2 px;
- 834, 390 и 360 px без horizontal overflow;
- burger open/Escape-close;
- рост hero и отсутствие наложений после подстановки длинного ACF-контента.

`npm run qa:live` подключается к чистому Chrome с публичным Playground на порту `9224` и подтверждает загрузку WordPress, темы, hero, стандартного WP-меню, demo-admin и ACF.

Перед browser QA запустите Chrome:

```bash
chrome --headless=new --remote-debugging-port=9223 --user-data-dir=.chrome-qa http://127.0.0.1:8881/
npm run qa:browser
```

Для live QA используйте порт `9224` и публичную Playground-ссылку из раздела выше:

```bash
chrome --headless=new --remote-debugging-port=9224 --user-data-dir=.chrome-live "PLAYGROUND_URL"
npm run qa:live
```

Проверка нижней границы PHP: `npm run start:php74`, затем открыть `http://127.0.0.1:8883/`.

Дополнительно проверены WordPress latest / PHP 8.3, нижняя граница PHP 7.4, активный ACF 6.8.9, demo-login и наличие всех полей в редакторе главной. Актуальные Chrome проверены в runtime; Firefox и Safari проверены статически по используемым стандартным CSS/DOM API.

## Структура

```text
wp-content/themes/migrapro-header-hero/
├── assets/
│   ├── css/main.css
│   ├── fonts/
│   ├── images/
│   └── js/navigation.js
├── inc/acf-fields.php
├── front-page.php
├── functions.php
├── header.php
├── footer.php
├── index.php
├── screenshot.png
└── style.css
```

Происхождение и условия использования изображений и шрифтов описаны в `ASSETS.md`.

## Отклонения от макета

- Исправлены опечатки исходного Figma-текста: `гранжданство` → `гражданство`, `Компаниями` → `Компаниям`.
- В mobile-карточке работодателей не выведены две случайно оставленные дублирующие кнопки с чужими подписями. Оставлена одна профильная CTA, как в desktop-версии и исходном прототипе.
- Планшетного frame в Figma нет, поэтому состояние 700–1199 px построено как промежуточная двухколоночная композиция без наложений.
- Светло-голубой цвет надзаголовков карточек затемнён до основного синего, чтобы текст проходил WCAG AA по контрасту.
