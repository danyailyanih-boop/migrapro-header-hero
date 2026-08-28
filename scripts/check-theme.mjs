import fs from 'node:fs';
import path from 'node:path';

const root = path.resolve('wp-content/themes/northstar-hero');
const required = [
  'style.css',
  'functions.php',
  'header.php',
  'front-page.php',
  'footer.php',
  'index.php',
  'inc/acf-fields.php',
  'inc/customizer.php',
  'assets/css/main.css',
  'assets/js/navigation.js',
  'assets/images/hero-visual.svg'
];

const missing = required.filter((file) => !fs.existsSync(path.join(root, file)));
if (missing.length) {
  console.error(`Missing theme files:\n${missing.map((file) => `- ${file}`).join('\n')}`);
  process.exit(1);
}

const phpFiles = required.filter((file) => file.endsWith('.php'));
for (const file of phpFiles) {
  const source = fs.readFileSync(path.join(root, file), 'utf8');
  if (!source.startsWith('<?php')) throw new Error(`${file}: missing PHP opening tag`);
  if (source.includes('href="#"') && file !== 'front-page.php') {
    throw new Error(`${file}: hard-coded placeholder navigation link found`);
  }
}

const header = fs.readFileSync(path.join(root, 'header.php'), 'utf8');
if (!header.includes('wp_nav_menu') || !header.includes("'theme_location' => 'primary'")) {
  throw new Error('Primary navigation must use the WordPress menu API.');
}

const frontPage = fs.readFileSync(path.join(root, 'front-page.php'), 'utf8');
for (const field of ['hero_title', 'hero_text', 'hero_button_label', 'hero_button_url']) {
  if (!frontPage.includes(field)) throw new Error(`front-page.php: ${field} is not editable`);
}

const css = fs.readFileSync(path.join(root, 'assets/css/main.css'), 'utf8');
if (!css.includes('@media (max-width: 600px)') || !css.includes(':focus-visible')) {
  throw new Error('Responsive or keyboard-focus styles are missing.');
}

console.log(`Theme check passed (${required.length} required files).`);
