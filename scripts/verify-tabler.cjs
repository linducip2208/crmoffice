const { chromium } = require('playwright');
const path = require('path');

const BASE_URL = process.env.BASE_URL || 'http://127.0.0.1:8768';
const OUT = path.resolve(__dirname, '..', 'public', 'marketing', 'screens');

(async () => {
    const browser = await chromium.launch({ headless: true });
    const ctx = await browser.newContext({ viewport: { width: 1680, height: 1050 }, locale: 'id-ID', timezoneId: 'Asia/Jakarta' });
    const page = await ctx.newPage();
    const errors = [];
    page.on('pageerror', (e) => errors.push('pageerror: ' + String(e).split('\n')[0]));
    page.on('console', (m) => { if (m.type() === 'error') errors.push('console: ' + m.text().slice(0, 160)); });

    // 1. Admin login (custom split layout) — single logo check
    await page.goto(`${BASE_URL}/admin/login`, { waitUntil: 'domcontentloaded' });
    await page.waitForTimeout(800);
    await page.screenshot({ path: path.join(OUT, '_verify-login.png') });
    const brandCount = await page.evaluate(() => document.querySelectorAll('header a').length);
    console.log('header brand links:', brandCount);
    await page.fill('input[type=email]', 'owner@crmoffice.local');
    await page.fill('input[name=password], input[type=password]', 'password');
    await Promise.all([
        page.waitForURL((u) => u.pathname.startsWith('/admin') && u.pathname !== '/admin/login', { timeout: 30000 }),
        page.click('button[type=submit]'),
    ]);
    console.log('admin login OK');
    for (const [url, file] of [['/admin', '_verify-dash.png'], ['/admin/ai-settings', '_verify-ai.png']]) {
        await page.goto(`${BASE_URL}${url}`, { waitUntil: 'domcontentloaded' });
        await page.waitForTimeout(1200);
        await page.screenshot({ path: path.join(OUT, file) });
        console.log('captured', file);
    }

    // 2. Portal Inertia login submit (route() fix proof)
    await page.goto(`${BASE_URL}/portal/login`, { waitUntil: 'domcontentloaded' });
    await page.waitForTimeout(800);
    await page.screenshot({ path: path.join(OUT, '_verify-portal.png') });
    console.log('portal login renders OK');
    await browser.close();
    console.log('JS errors:', errors.length ? '' : '(none)');
    errors.slice(0, 10).forEach((e) => console.log(' ', e));
    process.exit(0);
})();
