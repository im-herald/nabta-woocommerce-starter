// Builds the theme's inline SVG sprite from the vendored icon packages.
// Usage: node D:/local-sites/store-demo-1/tools/icons/build-sprite.mjs
// Sources (downloaded with `npm pack`, untrusted data, read only):
//   vendor/lucide/icons/*.svg          Lucide 1.67.0, ISC
//   vendor/simple-icons/icons/*.svg    Simple Icons 16.36.0, CC0 1.0 (brand glyphs only)
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const lucideDir = path.join(here, 'vendor', 'lucide', 'icons');
const brandDir = path.join(here, 'vendor', 'simple-icons', 'icons');
const outDir = path.resolve(here, '..', '..', 'app', 'public', 'wp-content', 'themes', 'nabta', 'assets', 'icons');

// Logical names → Lucide file names. Keep this list small; every icon ships on every page.
const LUCIDE = {
  search: 'search', user: 'user', heart: 'heart', cart: 'shopping-cart', bag: 'shopping-bag', menu: 'menu', close: 'x',
  'chevron-down': 'chevron-down', 'chevron-up': 'chevron-up', 'chevron-start': 'chevron-right', 'chevron-end': 'chevron-left',
  'arrow-start': 'arrow-right', 'arrow-end': 'arrow-left', 'arrow-up-end': 'arrow-up-left', plus: 'plus', minus: 'minus', trash: 'trash-2',
  check: 'check', 'check-circle': 'circle-check', alert: 'circle-alert', info: 'info', help: 'circle-help', truck: 'truck', package: 'package',
  returns: 'rotate-ccw', shield: 'shield-check', cash: 'banknote', card: 'credit-card', pin: 'map-pin', phone: 'phone', mail: 'mail',
  chat: 'message-circle', clock: 'clock', star: 'star', eye: 'eye', 'eye-off': 'eye-off', filter: 'sliders-horizontal', grid: 'layout-grid',
  share: 'share-2', copy: 'copy', link: 'link', home: 'home', tag: 'tag', percent: 'percent', bell: 'bell', lock: 'lock', login: 'log-in',
  logout: 'log-out', settings: 'settings', external: 'external-link', zoom: 'zoom-in', image: 'image', spinner: 'loader-circle',
  headphones: 'headphones', smartphone: 'smartphone', laptop: 'laptop', cable: 'cable', badge: 'badge-check', gift: 'gift', store: 'store',
  send: 'send', attach: 'paperclip', refresh: 'refresh-cw', wallet: 'wallet', box: 'box', 'list': 'list', 'sort': 'arrow-up-down',
  'map': 'map', 'calendar': 'calendar', 'file': 'file-text', 'shopping': 'shopping-basket', 'wrench': 'wrench', 'thumbs-up': 'thumbs-up',
};
const BRANDS = ['whatsapp', 'facebook', 'instagram', 'x', 'tiktok', 'youtube'];

function inner(svg) {
  const m = svg.match(/<svg[^>]*>([\s\S]*?)<\/svg>/);
  if (!m) throw new Error('no <svg> root');
  return m[1].replace(/<!--[\s\S]*?-->/g, '').replace(/\s+/g, ' ').trim();
}

const symbols = [];
for (const [name, file] of Object.entries(LUCIDE)) {
  const p = path.join(lucideDir, file + '.svg');
  if (!fs.existsSync(p)) throw new Error('missing lucide icon: ' + file);
  symbols.push(`<symbol id="i-${name}" viewBox="0 0 24 24">${inner(fs.readFileSync(p, 'utf8'))}</symbol>`);
}
for (const b of BRANDS) {
  const p = path.join(brandDir, b + '.svg');
  if (!fs.existsSync(p)) throw new Error('missing brand icon: ' + b);
  symbols.push(`<symbol id="b-${b}" viewBox="0 0 24 24">${inner(fs.readFileSync(p, 'utf8'))}</symbol>`);
}
fs.mkdirSync(outDir, { recursive: true });
const sprite = `<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">${symbols.join('')}</svg>\n`;
fs.writeFileSync(path.join(outDir, 'sprite.svg'), sprite);
fs.writeFileSync(path.join(outDir, 'LICENSE.txt'), [
  'Icon sprite for the nabta theme. Built by tools/icons/build-sprite.mjs; do not edit by hand.',
  '',
  'Outline icons (symbol ids i-*): Lucide 1.67.0, https://lucide.dev — ISC License',
  fs.readFileSync(path.join(here, 'vendor', 'lucide', 'LICENSE'), 'utf8').trim(),
  '',
  'Brand glyphs (symbol ids b-*): Simple Icons 16.36.0, https://simpleicons.org — CC0 1.0 Universal.',
  'Brand marks remain the property of their owners; they are used only to link to the store\'s own accounts.',
  '',
].join('\n'));
fs.writeFileSync(path.join(outDir, 'names.json'), JSON.stringify({ icons: Object.keys(LUCIDE), brands: BRANDS }, null, 1));
console.log('sprite:', symbols.length, 'symbols,', Buffer.byteLength(sprite), 'bytes ->', outDir);
