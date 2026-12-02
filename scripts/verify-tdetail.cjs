const { chromium } = require('playwright');
const path = require('path');

const BASE_URL = process.env.BASE_URL || 'http://127.0.0.1:8774';
const OUT = path.resolve(__dirname, '..', 'public', 'marketing', 'screens');

(async () => {
    const browser = await chromium.launch({ headless: true });
    const ctx = await browser.newContext({ viewport: { width: 1680, height: 1050 }, locale: 'id-ID', timezoneId: 'Asia/Jakarta' });
    const page = await ctx.newPage();
    const errors = [];
    page.on('pageerror', (e) => errors.push('pageerror: ' + String(e).split('\n')[0]));
    page.on('console', (m) => { if (m.type() === 'error') errors.push('console: ' + m.text().slice(0, 160)); });

    await page.goto(`${BASE_URL}/admin/login`, { waitUntil: 'domcontentloaded' });
    await page.fill('input[type=email]', 'owner@crmoffice.local');
    await page.fill('input[name=password], input[type=password]', 'password');
    await Promise.all([
        page.waitForURL((u) => u.pathname.startsWith('/admin') && u.pathname !== '/admin/login', { timeout: 30000 }),
        page.click('button[type=submit]'),
    ]);
    const firstHref = async (sel) => page.evaluate((s) => {
        const a = document.querySelector(s);
        return a ? a.getAttribute('href') : null;
    }, sel);
    // detail tiket pertama
    await page.goto(`${BASE_URL}/t/r/tickets`, { waitUntil: 'domcontentloaded' });
    let href = await firstHref('a[href*="/t/r/tickets/"][href$="/edit"]');
    let id = href ? href.split('/').slice(-2, -1)[0] : null;
    if (id) {
        await page.goto(`${BASE_URL}/t/r/tickets/${id}`, { waitUntil: 'domcontentloaded' });
        await page.waitForTimeout(1000);
        await page.screenshot({ path: path.join(OUT, '_verify-t-ticket.png') });
        console.log('captured ticket detail');
    }
    // detail invoice pertama
    await page.goto(`${BASE_URL}/t/r/invoices`, { waitUntil: 'domcontentloaded' });
    href = await firstHref('a[href*="/t/r/invoices/"][href$="/edit"]');
    id = href ? href.split('/').slice(-2, -1)[0] : null;
    if (id) {
        await page.goto(`${BASE_URL}/t/r/invoices/${id}`, { waitUntil: 'domcontentloaded' });
        await page.waitForTimeout(1000);
        await page.screenshot({ path: path.join(OUT, '_verify-t-invoiced.png') });
        console.log('captured invoice detail');
    }
    for (const [url, file] of [['/t/calendar', '_verify-t-cal.png'], ['/t/settings', '_verify-t-settings.png'], ['/t/ai-settings', '_verify-t-ai.png'], ['/t/web-to-lead', '_verify-t-wtl.png'], ['/t/profile', '_verify-t-profile.png']]) {
        await page.goto(`${BASE_URL}${url}`, { waitUntil: 'domcontentloaded' });
        await page.waitForTimeout(1000);
        await page.screenshot({ path: path.join(OUT, file) });
        console.log('captured', file);
    }
    await browser.close();
    console.log('JS errors:', errors.length ? '' : '(none)');
    errors.slice(0, 10).forEach((e) => console.log(' ', e));
    process.exit(errors.length ? 1 : 0);
})();
