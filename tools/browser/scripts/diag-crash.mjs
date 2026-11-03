// Diagnostic: bisect a renderer crash by blocking resource groups. Usage: node run.mjs scripts/diag-crash.mjs '{"url":"/"}'
export default async function ({ context, BASE, args }) {
  const url = BASE + (args.url || '/');
  const configs = args.configs || [
    { name: 'all', block: [] },
    { name: 'no-woochat', block: ['/plugins/woochat/'] },
    { name: 'no-theme-js', block: ['/themes/nabta/assets/js/'] },
    { name: 'no-theme-css', block: ['/themes/nabta/assets/css/'] },
    { name: 'no-fonts', block: ['.woff2', '.woff'] },
    { name: 'no-js-at-all', block: ['.js'] },
    { name: 'no-css-at-all', block: ['.css'] },
    { name: 'no-images', block: ['/uploads/', '.svg', '.png', '.jpg', '.webp'] },
  ];
  const out = [];
  for (const c of configs) {
    const page = await context.newPage();
    const blocked = [];
    await page.route('**/*', route => {
      const u = route.request().url();
      if (c.block.some(b => u.includes(b))) { blocked.push(u.slice(0, 100)); return route.abort(); }
      return route.continue();
    });
    let err = null, state = null;
    const t0 = Date.now();
    try {
      await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 25000 });
      state = await page.evaluate(() => ({ readyState: document.readyState, title: document.title.slice(0, 40), h: document.documentElement.scrollHeight }));
    } catch (e) { err = String(e.message || e).split('\n')[0].slice(0, 120); }
    out.push({ name: c.name, ms: Date.now() - t0, err, state, blockedCount: blocked.length });
    try { await page.close(); } catch {}
  }
  return out;
}
