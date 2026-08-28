const debugPort = process.env.CHROME_DEBUG_PORT || '9224';
const targetUrl = process.env.PLAYGROUND_URL || 'https://playground.wordpress.net/';
const targets = await fetch(`http://127.0.0.1:${debugPort}/json/list`).then((response) => response.json());
const target = targets.find((item) => item.type === 'page' && item.url.startsWith(targetUrl));

if (!target) throw new Error(`No Playground page found on Chrome port ${debugPort}`);

const socket = new WebSocket(target.webSocketDebuggerUrl);
const pending = new Map();
const contexts = new Map();
let commandId = 0;

await new Promise((resolve, reject) => {
  socket.addEventListener('open', resolve, { once: true });
  socket.addEventListener('error', reject, { once: true });
});

socket.addEventListener('message', (event) => {
  const message = JSON.parse(event.data);
  if (message.method === 'Runtime.executionContextCreated') {
    contexts.set(message.params.context.id, message.params.context);
  }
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

await send('Runtime.enable');
await send('Page.enable');

let result = null;
let runtimeContextId = null;
for (let attempt = 0; attempt < 120 && !result; attempt += 1) {
  for (const context of contexts.values()) {
    if (context.auxData && context.auxData.isDefault === false) continue;
    try {
      const evaluation = await send('Runtime.evaluate', {
        contextId: context.id,
        expression: `(() => ({
          href: location.href,
          title: document.title,
          lang: document.documentElement.lang,
          hero: Boolean(document.querySelector('.hero__title')),
          heroText: document.querySelector('.hero__title')?.textContent.trim() || '',
          menu: Boolean(document.querySelector('#primary-menu')),
          theme: Boolean(document.querySelector('#migrapro-main-css')),
          overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
          externalDemoLinks: [...document.querySelectorAll('.primary-menu a, .header-consultation, .hero .button')]
            .map((link) => link.href)
            .filter((href) => new URL(href).origin !== location.origin),
          newTabLinks: [...document.querySelectorAll('.primary-menu a, .header-consultation, .hero .button')]
            .filter((link) => link.target && link.target !== '_self')
            .map((link) => link.href),
          bodyText: document.body?.innerText.slice(0, 500) || ''
        }))()`,
        returnByValue: true
      });
      if (evaluation.result.value?.hero) {
        result = evaluation.result.value;
        runtimeContextId = context.id;
      }
    } catch {
      // Contexts can disappear while Playground replaces its boot screen.
    }
  }
  if (!result) await new Promise((resolve) => setTimeout(resolve, 1000));
}

if (!result) throw new Error('The WordPress hero did not render in the public Playground preview.');
if (!result.menu || !result.theme) throw new Error('The live preview is missing the WP menu or theme stylesheet.');
if (!result.heroText.includes('Миграционные услуги')) throw new Error('The live preview has unexpected hero content.');
if (!result.lang.toLowerCase().startsWith('ru')) throw new Error(`The live preview has incorrect language: ${result.lang}`);
if (result.overflow !== 0) throw new Error(`The live preview has ${result.overflow}px horizontal overflow.`);
if (result.externalDemoLinks.length) throw new Error(`The live preview opens external demo links: ${result.externalDemoLinks.join(', ')}`);
if (result.newTabLinks.length) throw new Error(`The live preview opens new tabs: ${result.newTabLinks.join(', ')}`);

if (!runtimeContextId) throw new Error('The public WordPress execution context was not found.');

const targetsBeforeClick = await send('Target.getTargets');
const pageCountBeforeClick = targetsBeforeClick.targetInfos.filter((target) => target.type === 'page').length;
const clickCheck = await send('Runtime.evaluate', {
  contextId: runtimeContextId,
  expression: `(async () => {
    document.querySelector('.primary-menu a').click();
    await new Promise((resolve) => setTimeout(resolve, 150));
    return { hash: location.hash };
  })()`,
  awaitPromise: true,
  returnByValue: true
});
const targetsAfterClick = await send('Target.getTargets');
const pageCountAfterClick = targetsAfterClick.targetInfos.filter((target) => target.type === 'page').length;
if (clickCheck.result.value?.hash !== '#hero' || pageCountAfterClick !== pageCountBeforeClick) {
  throw new Error('A demo navigation click did not stay in the current WordPress tab.');
}

const adminCheck = await send('Runtime.evaluate', {
  contextId: runtimeContextId,
  expression: `(async () => {
    await fetch('wp-login.php', { credentials: 'include' });
    const body = new URLSearchParams({
      log: 'admin',
      pwd: 'password',
      'wp-submit': 'Log In',
      redirect_to: new URL('wp-admin/', location.href).href,
      testcookie: '1'
    });
    const login = await fetch('wp-login.php', {
      method: 'POST',
      credentials: 'include',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body
    });
    const pages = await fetch('wp-json/wp/v2/pages?slug=home', { credentials: 'include' }).then((response) => response.json());
    const pageId = pages[0]?.id;
    const editor = await fetch('wp-admin/post.php?post=' + pageId + '&action=edit', { credentials: 'include' });
    const html = await editor.text();
    return {
      loginOk: login.url.includes('/wp-admin/'),
      editorOk: editor.ok && editor.url.includes('/wp-admin/post.php'),
      acfGroup: html.includes('group_migrapro_hero'),
      heroImageField: html.includes('field_migrapro_hero_image'),
      pageId
    };
  })()`,
  awaitPromise: true,
  returnByValue: true
});

const admin = adminCheck.result.value;
if (!admin?.loginOk || !admin.editorOk || !admin.acfGroup || !admin.heroImageField) {
  throw new Error(`The public demo admin or ACF editor is unavailable: ${JSON.stringify(admin)}`);
}

socket.close();
console.log(`Live preview QA passed (${result.href}, ${result.title}, demo admin + ACF).`);
