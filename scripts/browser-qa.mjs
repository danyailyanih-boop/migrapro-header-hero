import fs from 'node:fs';

const debugPort = process.env.CHROME_DEBUG_PORT || '9223';
const baseUrl = process.env.WP_BASE_URL || 'http://127.0.0.1:8881/';
const targets = await fetch(`http://127.0.0.1:${debugPort}/json/list`).then((response) => response.json());
const target = targets.find((item) => item.type === 'page' && item.url.startsWith(baseUrl));

if (!target) throw new Error(`No Chrome page found for ${baseUrl}`);

const socket = new WebSocket(target.webSocketDebuggerUrl);
const pending = new Map();
let commandId = 0;

await new Promise((resolve, reject) => {
  socket.addEventListener('open', resolve, { once: true });
  socket.addEventListener('error', reject, { once: true });
});

socket.addEventListener('message', (event) => {
  const message = JSON.parse(event.data);
  if (!message.id || !pending.has(message.id)) return;
  const { resolve, reject } = pending.get(message.id);
  pending.delete(message.id);
  if (message.error) reject(new Error(message.error.message));
  else resolve(message.result);
});

const send = (method, params = {}) => new Promise((resolve, reject) => {
  const id = ++commandId;
  pending.set(id, { resolve, reject });
  socket.send(JSON.stringify({ id, method, params }));
});

const evaluate = async (expression) => {
  const response = await send('Runtime.evaluate', {
    expression,
    awaitPromise: true,
    returnByValue: true
  });
  if (response.exceptionDetails) throw new Error(response.exceptionDetails.text);
  return response.result.value;
};

const waitForPage = async () => {
  for (let attempt = 0; attempt < 50; attempt += 1) {
    const ready = await evaluate("document.readyState === 'complete' && document.fonts.status === 'loaded'");
    if (ready) return;
    await new Promise((resolve) => setTimeout(resolve, 100));
  }
  throw new Error('Page or fonts did not finish loading.');
};

const getMetrics = () => evaluate(`(() => {
  const rect = (selector) => {
    const node = document.querySelector(selector);
    if (!node) return null;
    const box = node.getBoundingClientRect();
    return {
      x: Math.round(box.x * 10) / 10,
      y: Math.round(box.y * 10) / 10,
      width: Math.round(box.width * 10) / 10,
      height: Math.round(box.height * 10) / 10,
      display: getComputedStyle(node).display
    };
  };

  return {
    viewport: { width: innerWidth, height: innerHeight },
    overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
    header: rect('.site-header__card'),
    heroInner: rect('.hero__inner'),
    logo: rect('.brand, .custom-logo-link'),
    menu: rect('.primary-navigation'),
    toggle: rect('[data-menu-toggle]'),
    heroImage: rect('.hero__media'),
    heroCopy: rect('.hero__copy'),
    heroTitle: rect('.hero__title'),
    cards: rect('.hero__cards'),
    firstCard: rect('.path-card:first-child'),
    firstEyebrow: rect('.path-card:first-child .path-card__eyebrow'),
    firstTitle: rect('.path-card:first-child h2'),
    firstText: rect('.path-card:first-child .path-card__text'),
    firstActions: rect('.path-card:first-child .path-card__actions'),
    secondCard: rect('.path-card:nth-child(2)'),
    info: rect('.hero__info')
  };
})()`);

const assert = (condition, message) => {
  if (!condition) throw new Error(message);
};

await send('Runtime.enable');
await send('Page.enable');
await send('Network.enable');
await send('Network.setCacheDisabled', { cacheDisabled: true });

const viewports = [
  { name: 'desktop', width: 1796, height: 1000 },
  { name: 'desktop-compact', width: 1200, height: 900 },
  { name: 'tablet', width: 834, height: 1112 },
  { name: 'mobile', width: 390, height: 844 },
  { name: 'figma-mobile', width: 360, height: 900 }
];

const report = {};
for (const viewport of viewports) {
  await send('Emulation.setDeviceMetricsOverride', {
    width: viewport.width,
    height: viewport.height,
    deviceScaleFactor: 1,
    mobile: viewport.width < 700
  });
  await send('Page.navigate', { url: baseUrl });
  await waitForPage();

  const metrics = await getMetrics();
  assert(metrics.overflow === 0, `${viewport.name}: horizontal overflow is ${metrics.overflow}px`);
  assert(metrics.heroTitle && metrics.cards && metrics.info, `${viewport.name}: hero elements are missing`);

  if (viewport.name === 'desktop') {
    assert(Math.abs(metrics.header.x - 85) <= 2, `desktop: header x is ${metrics.header.x}`);
    assert(Math.abs(metrics.header.y - 49) <= 2, `desktop: header y is ${metrics.header.y}`);
    assert(Math.abs(metrics.header.width - 1673) <= 2, `desktop: header width is ${metrics.header.width}`);
    assert(Math.abs(metrics.heroImage.x - 930) <= 2, `desktop: image x is ${metrics.heroImage.x}`);
    assert(Math.abs(metrics.heroImage.y - 202) <= 2, `desktop: image y is ${metrics.heroImage.y}`);
    assert(Math.abs(metrics.heroCopy.x - 81) <= 2, `desktop: copy x is ${metrics.heroCopy.x}`);
    assert(Math.abs(metrics.heroCopy.y - 242) <= 2, `desktop: copy y is ${metrics.heroCopy.y}`);
    assert(Math.abs(metrics.cards.x - 81) <= 2, `desktop: cards x is ${metrics.cards.x}`);
    assert(Math.abs(metrics.cards.y - 524) <= 2, `desktop: cards y is ${metrics.cards.y}`);
    assert(Math.abs(metrics.info.x - 1419) <= 2, `desktop: info x is ${metrics.info.x}`);
    assert(Math.abs(metrics.info.y - 637) <= 2, `desktop: info y is ${metrics.info.y}`);
  } else if (viewport.width < 1200) {
    assert(metrics.toggle && metrics.toggle.display !== 'none', `${viewport.name}: burger is not visible`);
    await evaluate("document.querySelector('[data-menu-toggle]').click()");
    const open = await evaluate(`({
      expanded: document.querySelector('[data-menu-toggle]').getAttribute('aria-expanded'),
      menuDisplay: getComputedStyle(document.querySelector('.site-header__bottom')).display
    })`);
    assert(open.expanded === 'true' && open.menuDisplay !== 'none', `${viewport.name}: burger did not open the menu`);
    await evaluate("document.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape' }))");
    const closed = await evaluate(`({
      expanded: document.querySelector('[data-menu-toggle]').getAttribute('aria-expanded'),
      focusReturned: document.activeElement === document.querySelector('[data-menu-toggle]')
    })`);
    assert(closed.expanded === 'false', `${viewport.name}: Escape did not close the menu`);
    assert(closed.focusReturned, `${viewport.name}: focus did not return to the burger`);
    await evaluate("document.querySelector('[data-menu-toggle]').click(); document.body.dispatchEvent(new MouseEvent('click', { bubbles: true }))");
    const outsideClosed = await evaluate("document.querySelector('[data-menu-toggle]').getAttribute('aria-expanded')");
    assert(outsideClosed === 'false', `${viewport.name}: outside click did not close the menu`);
  }

  if (viewport.width === 360) {
    assert(Math.abs(metrics.header.height - 73) <= 2, `mobile: header height is ${metrics.header.height}`);
    assert(Math.abs(metrics.heroImage.x + 29) <= 2, `mobile: image x is ${metrics.heroImage.x}`);
    assert(Math.abs(metrics.heroImage.width - 418) <= 2, `mobile: image width is ${metrics.heroImage.width}`);
    assert(Math.abs(metrics.heroCopy.x - 17) <= 2, `mobile: copy x is ${metrics.heroCopy.x}`);
    assert(Math.abs(metrics.heroTitle.width - 327) <= 2, `mobile: title width is ${metrics.heroTitle.width}`);
  }

  report[viewport.name] = metrics;

  const layout = await send('Page.getLayoutMetrics');
  const screenshot = await send('Page.captureScreenshot', {
    format: 'png',
    captureBeyondViewport: true,
    clip: {
      x: 0,
      y: 0,
      width: viewport.width,
      height: Math.ceil(layout.cssContentSize.height),
      scale: 1
    }
  });
  fs.writeFileSync(`qa-migrapro-${viewport.name}.png`, screenshot.data, 'base64');

  if (viewport.name === 'desktop') {
    const longContent = await evaluate(`(() => {
      const before = document.querySelector('.hero__inner').getBoundingClientRect().height;
      document.querySelector('.path-card:first-child h2').textContent = 'Очень длинный заголовок карточки для проверки изменения контента из административной панели';
      document.querySelector('.path-card:first-child .path-card__text').textContent = 'Длинный текст без ограничения по количеству строк. '.repeat(14);
      document.querySelector('.path-card:first-child .button--primary').textContent = 'Очень длинная подпись основной кнопки';
      const inner = document.querySelector('.hero__inner').getBoundingClientRect();
      const card = document.querySelector('.path-card:first-child').getBoundingClientRect();
      const info = document.querySelector('.hero__info').getBoundingClientRect();
      return {
        before,
        after: inner.height,
        overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
        cardInside: card.bottom <= inner.bottom + 1,
        infoInside: info.bottom <= inner.bottom + 1
      };
    })()`);
    assert(longContent.after > longContent.before, 'desktop: hero did not grow for long ACF content');
    assert(longContent.overflow === 0, 'desktop: long ACF content caused horizontal overflow');
    assert(longContent.cardInside && longContent.infoInside, 'desktop: long ACF content escaped the hero');

    const longMenu = await evaluate(`(async () => {
      document.querySelectorAll('.primary-menu a').forEach((link, index) => {
        link.textContent = 'Очень длинный пункт меню ' + (index + 1) + ' для проверки WordPress';
      });
      window.dispatchEvent(new Event('resize'));
      await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
      const header = document.querySelector('[data-site-header]');
      return {
        collapsed: header.classList.contains('is-menu-collapsed'),
        overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
        burgerVisible: getComputedStyle(document.querySelector('[data-menu-toggle]')).display !== 'none'
      };
    })()`);
    assert(longMenu.collapsed && longMenu.burgerVisible, 'desktop: a long WP menu did not collapse into the burger');
    assert(longMenu.overflow === 0, 'desktop: long WP menu caused horizontal overflow');
  }
}

socket.close();
console.log(`Browser QA passed (${Object.keys(report).join(', ')}).`);
