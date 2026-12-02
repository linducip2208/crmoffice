const { chromium } = require('playwright');
const path = require('path');
(async () => {
    const browser = await chromium.launch({ headless: true });
    const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await ctx.newPage();
    await page.goto('http://127.0.0.1:8000/admin/login', { waitUntil: 'networkidle', timeout: 30000 });
    await page.fill('input[type=email]', 'owner@crmoffice.local');
    await page.fill('input[name=password], input[type=password]', 'password');
    await Promise.all([
        page.waitForURL((u) => u.pathname.startsWith('/admin') && u.pathname !== '/admin/login', { timeout: 30000 }),
        page.click('button[type=submit]'),
    ]);
    await page.waitForTimeout(2000);
    await page.mouse.move(700, 500);
    await page.getByRole('button', { name: /Master Data/ }).first().hover();
    await page.waitForTimeout(500);
    await page.screenshot({ path: path.resolve('public/marketing/landing/_check-md.png') });
    await browser.close();
    console.log('saved');
})();
