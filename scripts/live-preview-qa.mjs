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
for (let attempt = 0; attempt < 120 && !result; attempt += 1) {
  for (const context of contexts.values()) {
    if (context.auxData && context.auxData.isDefault === false) continue;
    try {
      const evaluation = await send('Runtime.evaluate', {
        contextId: context.id,
        expression: `(() => ({
          href: location.href,
          title: document.title,
          hero: Boolean(document.querySelector('.hero__title')),
          heroText: document.querySelector('.hero__title')?.textContent.trim() || '',
          menu: Boolean(document.querySelector('#primary-menu')),
          theme: Boolean(document.querySelector('#migrapro-main-css')),
          overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
          bodyText: document.body?.innerText.slice(0, 500) || ''
        }))()`,
        returnByValue: true
      });
      if (evaluation.result.value?.hero) result = evaluation.result.value;
    } catch {
      // Contexts can disappear while Playground replaces its boot screen.
    }
  }
  if (!result) await new Promise((resolve) => setTimeout(resolve, 1000));
}

socket.close();

if (!result) throw new Error('The WordPress hero did not render in the public Playground preview.');
if (!result.menu || !result.theme) throw new Error('The live preview is missing the WP menu or theme stylesheet.');
if (!result.heroText.includes('Миграционные услуги')) throw new Error('The live preview has unexpected hero content.');
if (result.overflow !== 0) throw new Error(`The live preview has ${result.overflow}px horizontal overflow.`);

console.log(`Live preview QA passed (${result.href}, ${result.title}).`);
