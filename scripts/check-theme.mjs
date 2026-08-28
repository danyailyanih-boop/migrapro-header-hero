import fs from 'node:fs';
import path from 'node:path';

const root = path.resolve('wp-content/themes/migrapro-header-hero');
const required = [
  'style.css',
  'functions.php',
  'header.php',
  'front-page.php',
  'footer.php',
  'index.php',
  'inc/acf-fields.php',
  'assets/css/main.css',
  'assets/js/navigation.js',
  'assets/fonts/inter-cyrillic.woff2',
  'assets/fonts/inter-latin.woff2',
  'assets/images/migrapro-logo.png',
  'assets/images/migrapro-hero.webp'
];

const missing = required.filter((file) => !fs.existsSync(path.join(root, file)));
if (missing.length) {
  throw new Error(`Missing theme files:\n${missing.map((file) => `- ${file}`).join('\n')}`);
}

const readThemeFile = (file) => fs.readFileSync(path.join(root, file), 'utf8');
const phpFiles = required.filter((file) => file.endsWith('.php'));
for (const file of phpFiles) {
  const source = readThemeFile(file);
  if (!source.startsWith('<?php')) throw new Error(`${file}: missing PHP opening tag`);
  if (/href=["']#["']/.test(source)) throw new Error(`${file}: placeholder link found`);
}

const functions = readThemeFile('functions.php');
for (const forbidden of ['HTTP_X_FORWARDED_HOST', 'after_switch_theme', 'wp_create_nav_menu']) {
  if (functions.includes(forbidden)) throw new Error(`functions.php: unsafe theme side effect found (${forbidden})`);
}

const header = readThemeFile('header.php');
if (!header.includes('has_nav_menu') || !header.includes('wp_nav_menu') || !header.includes("'theme_location' => 'primary'")) {
  throw new Error('Header must conditionally render the standard WordPress primary menu.');
}
if (!header.includes("'depth'          => 1")) {
  throw new Error('The flat Figma navigation must limit wp_nav_menu() to one level.');
}

const frontPage = readThemeFile('front-page.php');
const editableFields = [
  'hero_title',
  'hero_text',
  'hero_direction',
  'hero_image',
  'hero_primary_label',
  'hero_primary_url',
  'hero_secondary_label',
  'hero_secondary_url',
  'hero_foreign_eyebrow',
  'hero_foreign_title',
  'hero_foreign_text',
  'hero_business_eyebrow',
  'hero_business_title',
  'hero_business_text',
  'hero_business_label',
  'hero_business_url',
  'hero_offices_text',
  'hero_area_text'
];
for (const field of editableFields) {
  if (!frontPage.includes(field)) throw new Error(`front-page.php: ${field} is not editable`);
}
if (!frontPage.includes('wp_get_attachment_image')) {
  throw new Error('Uploaded hero images must use responsive WordPress image markup.');
}

const acf = readThemeFile('inc/acf-fields.php');
for (const field of editableFields) {
  if (!acf.includes(`'name'          => '${field}'`) && !acf.includes(`'name'          => '${field}',`)) {
    throw new Error(`inc/acf-fields.php: ${field} is not registered`);
  }
}

const css = readThemeFile('assets/css/main.css');
for (const token of ['@media (min-width: 1200px)', '@media (min-width: 700px) and (max-width: 1199px)', ':focus-visible', 'overflow-wrap: anywhere']) {
  if (!css.includes(token)) throw new Error(`main.css: required responsive/accessibility rule missing (${token})`);
}

for (const blueprintFile of ['blueprint.json', 'blueprint.local.json', 'blueprint.smoke.json']) {
  const blueprint = JSON.parse(fs.readFileSync(path.resolve(blueprintFile), 'utf8'));
  if (blueprint.landingPage !== '/' || !Array.isArray(blueprint.steps)) {
    throw new Error(`${blueprintFile}: invalid landing page or steps`);
  }
  const source = JSON.stringify(blueprint);
  if (source.includes('migra-pro.com') || !source.includes("home_url('/#hero')")) {
    throw new Error(`${blueprintFile}: demo links must stay inside WordPress`);
  }
  if (!source.includes('migrapro-demo-locale.php') || !source.includes('ru_RU')) {
    throw new Error(`${blueprintFile}: Russian locale setup is missing`);
  }
}

console.log(`Theme check passed (${required.length} required files, ${editableFields.length} editable fields).`);
