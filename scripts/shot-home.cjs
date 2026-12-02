const { chromium } = require('playwright');
const path = require('path');

(async () => {
    const browser = await chromium.launch({ headless: true });
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
    const page = await ctx.newPage();
    const errors = [];
    page.on('pageerror', (e) => errors.push('pageerror: ' + String(e).split('\n')[0]));
    await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle', timeout: 30000 });
    await page.waitForTimeout(1500);
    await page.screenshot({ path: path.resolve('public/marketing/landing/_check-home.png'), fullPage: true });
    console.log('saved _check-home.png, title=', await page.title());
    console.log('errors:', errors.length ? errors.join(' | ') : '(none)');
    await browser.close();
})();
