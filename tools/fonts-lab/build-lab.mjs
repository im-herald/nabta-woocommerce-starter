// Generates one HTML specimen page per font family found in tools/fonts-lab/<family>/*.ttf|otf|woff2
// plus an index, then screenshots each with the local Chrome harness.
// Usage: node build-lab.mjs [--no-shots]
import fs from 'node:fs';
import path from 'node:path';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const harness = path.resolve(here, '..', 'browser');
const outDir = path.join(here, 'out');
fs.mkdirSync(outDir, { recursive: true });

const families = fs.readdirSync(here, { withFileTypes: true })
  .filter(d => d.isDirectory() && d.name !== 'out' && d.name !== 'node_modules')
  .map(d => d.name);

const SAMPLES = {
  nav: ['الرئيسية', 'الموبايلات', 'اللابتوبات', 'السماعات', 'الإكسسوارات', 'العروض', 'المفضلة', 'حسابي'],
  h1: 'تقنية على إيقاع يومك',
  h2: 'سماعات نَبْضة اللاسلكية',
  product: 'هاتف نَبْضة برو — iPhone 15 Pro Max 256GB',
  mixed: 'لابتوب Lenovo IdeaPad Slim 3 بمعالج Intel Core i5 ورام 16GB',
  body: 'هاتف تجريبي بخيارات ألوان؛ الصورة التوضيحية لا تعرض الألوان المتاحة. المنتجات والأسعار للعرض التجريبي فقط، والتوصيل داخل جمهورية مصر العربية.',
  prices: ['18,999 ج.م', '1,499 ج.م', '399.00 ج.م', 'EGP 22,999', '٢٢٬٩٩٩ ج.م'],
  ui: ['أضف إلى السلة', 'إتمام الطلب', 'تطبيق القسيمة', 'متوفر في المخزون: 5', 'غير متوفر', 'عرض 30%'],
  small: 'رقم الطلب: #35 · التاريخ: 2 نوفمبر 2026 · الإجمالي: 399 ج.م · طريقة الدفع: الدفع عند الاستلام',
  stress: 'ڤيديو 4K · ٪١٥ خصم · شاشة 6.7 بوصة، بلوتوث 5.3 · سماعات Sony WH-1000XM5 · أزرق / أسود · دفع تجريبي',
  table: [['iPhone 15 Pro Max 256GB', '18,999 ج.م'], ['لابتوب Lenovo IdeaPad Slim 3', '19,499 ج.م'], ['سماعات نَبْضة اللاسلكية', '399 ج.م'], ['الإجمالي', '38,897 ج.م']],
};

function fontFaces(family, files) {
  return files.map(f => {
    const name = f.toLowerCase();
    const variable = /\[|wght|variable/.test(name);
    let weight = '400';
    if (!variable) {
      if (/thin/.test(name)) weight = '100'; else if (/extralight/.test(name)) weight = '200'; else if (/light/.test(name)) weight = '300';
      else if (/medium/.test(name)) weight = '500'; else if (/semibold/.test(name)) weight = '600'; else if (/extrabold/.test(name)) weight = '800';
      else if (/black/.test(name)) weight = '900'; else if (/bold/.test(name)) weight = '700';
    } else weight = '100 900';
    const fmt = name.endsWith('.woff2') ? 'woff2' : name.endsWith('.otf') ? 'opentype' : 'truetype';
    return `@font-face{font-family:"${family}";src:url("${family}/${f}") format("${fmt}");font-weight:${weight};font-display:block;}`;
  }).join('\n');
}

const pages = [];
for (const fam of families) {
  const dir = path.join(here, fam);
  const files = fs.readdirSync(dir).filter(f => /\.(ttf|otf|woff2)$/i.test(f));
  if (!files.length) continue;
  const html = `<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>${fam}</title>
<style>
${fontFaces(fam, files)}
:root{--ink:#14181f;--muted:#5b6470;--line:#e3e6ea;--accent:#1455d8}
*{box-sizing:border-box}body{margin:0;padding:32px 40px;background:#fff;color:var(--ink);font-family:"${fam}",sans-serif;line-height:1.6}
header{display:flex;justify-content:space-between;align-items:baseline;border-bottom:1px solid var(--line);padding-bottom:12px;margin-bottom:20px}
header h1{font-size:22px;margin:0}header small{color:var(--muted);font-family:Consolas,monospace;font-size:12px;direction:ltr}
.row{display:grid;grid-template-columns:150px 1fr;gap:16px;align-items:baseline;padding:10px 0;border-bottom:1px dashed var(--line)}
.row .l{font-family:Consolas,monospace;font-size:11px;color:var(--muted);direction:ltr;text-align:left}
.nav{display:flex;gap:22px;font-weight:500;font-size:15px}.h1{font-size:44px;font-weight:800;line-height:1.2;letter-spacing:-.01em}.h2{font-size:28px;font-weight:700;line-height:1.3}
.product{font-size:20px;font-weight:600}.mixed{font-size:17px;font-weight:500}.body{font-size:16px;max-width:62ch}.body-sm{font-size:14px;max-width:62ch}
.prices{display:flex;gap:28px;font-size:26px;font-weight:700;font-variant-numeric:tabular-nums}.prices span{unicode-bidi:isolate}
.ui{display:flex;gap:12px;flex-wrap:wrap}.ui span{border:1px solid var(--line);border-radius:10px;padding:8px 14px;font-size:15px;font-weight:600}
.small{font-size:13px;color:var(--muted)}.weights{display:flex;gap:18px;flex-wrap:wrap;font-size:22px}
.mobile{max-width:360px;border:1px solid var(--line);border-radius:14px;padding:14px;margin-top:12px}.mobile .t{font-size:15px;font-weight:600}.mobile .p{font-size:17px;font-weight:700;margin-top:4px}.mobile .d{font-size:13px;color:var(--muted);line-height:1.5}
</style></head><body>
<header><h1>${fam}</h1><small>${files.join(' · ')}</small></header>
<div class="row"><div class="l">nav 15/500</div><div class="nav">${SAMPLES.nav.map(s => `<span>${s}</span>`).join('')}</div></div>
<div class="row"><div class="l">h1 44/800</div><div class="h1">${SAMPLES.h1}</div></div>
<div class="row"><div class="l">h2 28/700</div><div class="h2">${SAMPLES.h2}</div></div>
<div class="row"><div class="l">product 20/600</div><div class="product">${SAMPLES.product}</div></div>
<div class="row"><div class="l">mixed 17/500</div><div class="mixed">${SAMPLES.mixed}</div></div>
<div class="row"><div class="l">body 16/400</div><div class="body">${SAMPLES.body}</div></div>
<div class="row"><div class="l">body 14/400</div><div class="body-sm">${SAMPLES.body}</div></div>
<div class="row"><div class="l">prices 26/700 tabular</div><div class="prices">${SAMPLES.prices.map(s => `<span>${s}</span>`).join('')}</div></div>
<div class="row"><div class="l">ui 15/600</div><div class="ui">${SAMPLES.ui.map(s => `<span>${s}</span>`).join('')}</div></div>
<div class="row"><div class="l">small 13/400</div><div class="small">${SAMPLES.small}</div></div>
<div class="row"><div class="l">stress 15/500</div><div class="mixed" style="font-size:15px">${SAMPLES.stress}</div></div>
<div class="row"><div class="l">table 15 tabular</div><table style="border-collapse:collapse;min-width:420px;font-variant-numeric:tabular-nums">${SAMPLES.table.map(r => `<tr><td style="padding:6px 0;border-bottom:1px dashed var(--line)">${r[0]}</td><td style="padding:6px 0 6px 24px;border-bottom:1px dashed var(--line);text-align:left;direction:ltr;font-weight:600">${r[1]}</td></tr>`).join('')}</table></div>
<div class="row"><div class="l">weights 22</div><div class="weights">${[300, 400, 500, 600, 700, 800].map(w => `<span style="font-weight:${w}">نَبْضة ${w} Nabta</span>`).join('')}</div></div>
<div class="row"><div class="l">mobile card</div><div class="mobile"><div class="t">${SAMPLES.h2}</div><div class="p">1,499 ج.م <s style="color:var(--muted);font-weight:400;font-size:14px">1,999 ج.م</s></div><div class="d">${SAMPLES.body}</div></div></div>
</body></html>`;
  const file = path.join(here, `lab-${fam}.html`);
  fs.writeFileSync(file, html);
  pages.push({ fam, file });
}
fs.writeFileSync(path.join(here, 'lab-index.html'), `<!doctype html><meta charset="utf-8"><title>fonts lab</title><ul>${pages.map(p => `<li><a href="lab-${p.fam}.html">${p.fam}</a></li>`).join('')}</ul>`);
console.log('pages:', pages.map(p => p.fam).join(', '));

if (!process.argv.includes('--no-shots')) {
  for (const p of pages) {
    const url = 'file:///' + p.file.replace(/\\/g, '/');
    const out = path.join(outDir, `lab-${p.fam}.png`);
    try {
      const res = execFileSync('node', ['shot.mjs', url, out, '--full', '--w=1100', '--h=900'], { cwd: harness, encoding: 'utf8', env: { ...process.env, MSYS_NO_PATHCONV: '1' } });
      console.log(p.fam, res.trim().slice(0, 160));
    } catch (e) { console.log(p.fam, 'SHOT FAILED', String(e.stdout || e.message).slice(0, 300)); }
  }
}
