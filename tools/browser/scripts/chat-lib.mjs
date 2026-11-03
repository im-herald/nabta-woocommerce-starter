// Helpers for WooChat widget scripts: REST response capture and a widget state reader.
export function attachRest(page, rest) {
  page.on('response', async r => {
    if (!r.url().includes('/woochat/v1/')) return;
    let body = '';
    try { body = (await r.text()).slice(0, 400); } catch {}
    rest.push({ m: r.request().method(), url: r.url().replace('http://store-demo.local/wp-json/woochat/v1', '').slice(0, 120), status: r.status(), body });
  });
}

export async function widgetState(page) {
  return page.evaluate(() => {
    const root = document.getElementById('woochat-widget-root');
    const b = document.querySelector('[data-woochat-toggle]');
    const panel = document.querySelector('.woochat-widget__panel');
    const tx = s => { const e = root && root.querySelector(s); return e ? e.textContent.trim().replace(/\s+/g, ' ').slice(0, 140) : null; };
    const r = b && b.getBoundingClientRect();
    const pr = panel && panel.getBoundingClientRect();
    const nav = document.querySelector('.bottom-nav');
    const nr = nav && getComputedStyle(nav).display !== 'none' ? nav.getBoundingClientRect() : null;
    const D = window.woochatData || {};
    return {
      root: !!root, dir: root ? getComputedStyle(root).direction : null,
      bubble: b ? { cls: b.className, label: b.getAttribute('aria-label'), visible: getComputedStyle(b).display !== 'none' && r.width > 0, rect: { x: Math.round(r.x), y: Math.round(r.y), w: Math.round(r.width), h: Math.round(r.height), fromRight: Math.round(innerWidth - r.right), fromLeft: Math.round(r.left), fromBottom: Math.round(innerHeight - r.bottom) }, overlapsNav: nr ? r.bottom > nr.top + 1 : null, badge: tx('.woochat-widget__bubble-badge'), bg: getComputedStyle(b).backgroundColor } : null,
      panel: panel ? { open: panel.classList.contains('woochat-widget__panel--open'), rect: { x: Math.round(pr.x), y: Math.round(pr.y), w: Math.round(pr.width), h: Math.round(pr.height) }, visible: getComputedStyle(panel).display !== 'none' && getComputedStyle(panel).visibility !== 'hidden' } : null,
      title: tx('.woochat-widget__title'), status: tx('.woochat-widget__header-status-text'), chatStatus: tx('.woochat-widget__header-chat-status'), greeting: tx('.woochat-widget__greeting'),
      guestPrompt: tx('.woochat-widget__guest-prompt-heading'), guestPromptVisible: !!(root && root.querySelector('#woochat-guest-prompt') && root.querySelector('#woochat-guest-prompt').offsetParent !== null),
      activeViews: Array.from(root ? root.querySelectorAll('.woochat-widget__view--active') : []).map(v => v.className.replace(/woochat-widget__view(--active)?/g, '').trim()),
      error: tx('.woochat-widget__view--error'), empty: tx('.woochat-widget__empty-state'),
      messages: Array.from(root ? root.querySelectorAll('.woochat-widget__message') : []).map(m => ({ kind: (m.className.match(/message--(\w+)/) || [])[1], text: m.textContent.trim().replace(/\s+/g, ' ').slice(0, 110), status: (m.querySelector('.woochat-widget__message-status') || {}).textContent?.trim() })),
      statusBar: tx('.woochat-widget__status-bar'), statusAction: tx('.woochat-widget__status-action'), rating: tx('.woochat-widget__rating'), typing: !!(root && root.querySelector('.woochat-widget__typing--visible')),
      inputDisabled: !!(root && root.querySelector('.woochat-widget__input-area--disabled')), inputPlaceholder: (root && root.querySelector('.woochat-widget__input') || {}).placeholder,
      history: Array.from(root ? root.querySelectorAll('.woochat-widget__history-list li, .woochat-widget__history-list > *') : []).map(h => h.textContent.trim().replace(/\s+/g, ' ').slice(0, 80)),
      orderCard: tx('.woochat-widget__order-card'), orderCardButtons: Array.from(root ? root.querySelectorAll('.woochat-widget__order-card-actions button') : []).map(b => b.textContent.trim()),
      data: { keys: Object.keys(D).slice(0, 50), isOnline: D.isOnline, online: D.online, status: D.status, position: D.position, sessionId: D.sessionId || (D.session && D.session.id) || null, sessionStatus: D.session && D.session.status, user: D.user || D.userId || D.isLoggedIn, pollInterval: D.pollInterval, idlePollInterval: D.idlePollInterval },
    };
  });
}
