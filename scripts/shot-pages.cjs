const { chromium } = require('playwright');
const path = require('path');
(async () => {
    const browser = await chromium.launch({ headless: true });
    const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await ctx.newPage();
    const errs = [];
    page.on('pageerror', (e) => errs.push('pageerror: ' + String(e).split('\n')[0]));
    await page.goto('http://127.0.0.1:8000/admin/login', { waitUntil: 'networkidle', timeout: 30000 });
    await page.fill('input[type=email]', 'owner@crmoffice.local');
    await page.fill('input[name=password], input[type=password]', 'password');
    await Promise.all([
        page.waitForURL((u) => u.pathname.startsWith('/admin') && u.pathname !== '/admin/login', { timeout: 30000 }),
        page.click('button[type=submit]'),
    ]);
    await page.waitForTimeout(2000);
    for (const [url, file] of [['/admin/clients', '_check-page-clients.png'], ['/admin/leads', '_check-page-leads.png'], ['/admin/invoices/create', '_check-page-invcreate.png']]) {
        await page.goto(`http://127.0.0.1:8000${url}`, { waitUntil: 'networkidle', timeout: 30000 });
        await page.waitForTimeout(1800);
        await page.screenshot({ path: path.resolve('public/marketing/landing/' + file) });
        console.log('saved', file);
    }
    console.log('JS errors:', errs.length ? errs.join(' | ') : '(none)');
    await browser.close();
})();
