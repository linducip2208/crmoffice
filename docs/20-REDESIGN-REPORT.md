# 20 — Laporan Redesign World-Class SaaS (Implementasi Nyata)

Tanggal: 2026-10-28
Branch: main (clean sebelum mulai, 68 file diubah + 2 file baru)
Baseline test: 125 passed / 415 assertions (2026-10-28; suite saat ini 150 passed / 1122 assertions — verifikasi `php artisan test` 2026-12-02).

## 1. Ringkasan perubahan
Unifikasi brand ke emerald/teal (#059669/#0d9488), hilangkan logo ganda di login, poles Filament admin, portal Blade+Vue, halaman auth/error/public, token desain terpusat, timezone Asia/Jakarta, hapus CDN Alpine di layout publik (pakai Vite lokal).

## 2. Halaman & komponen diubah
- Auth: `filament/auth/login-layout.blade.php` (rewrite: hapus CDN tailwind, 1 logo via `x-brand-logo`, hero tanpa logo duplikat, a11y skip-link + focus-visible, demo box dipertahankan), `auth/login.blade.php` (1 logo — header marketing, hero tanpa logo, toggle password, loading state, role=alert), `auth/two-factor-challenge.blade.php` (warna emerald).
- Brand tunggal: `components/brand-logo.blade.php` (baru), `public/favicon.svg` (baru), `marketing/_layout.blade.php` (+favicon.svg), `AdminPanelProvider.php` (+favicon, logo 32px).
- Portal: `_layout.blade.php` (rewrite Tailwind + sticky nav desktop/mobile + active state + skip-link + kompatibilitas class lama `.card/.badge/.input` dengan palet emerald), `Dashboard.vue` (badge status, progress bar, empty state + CTA), `Login.vue` (emerald, toggle, Bahasa Indonesia, autofocus, aria-invalid).
- Publik: `public/_layout.blade.php` (Vite marketing.js ganti CDN Alpine, favicon, tanggal `timezone(config app)`), `portal/*`, `public/*`, `docs/layout`, `kb/_layout`, `pseo/_layout`, `welcome`, `errors/*`, `license/*`, `pdf/*`, `surveys/*`, `newsletter-form`, `meeting-notes-modal`, `web-to-lead-snippet`, `profile`, `reports/*` — semua indigo/blue/violet → emerald/teal.
- Dashboard: `RevenueChartWidget.php` (+`hasData`, +`periodLabel`), `revenue-chart.blade.php` (+deskripsi periode + empty state + CTA buat invoice + live-region data untuk screen reader).
- Sistem: `config/app.php` (`timezone => env('APP_TIMEZONE','Asia/Jakarta')`), `js/app.js` (progress Inertia #059669), `css/app.css` (+focus-visible, .table-scroll, .crm-card/.crm-badge), `filament/admin/theme.css` (+body #fafaf9, focus-visible, token radius/shadow/control/app-bg).

## 3. Logo ganda — akar & perbaikan
Akar: `login-layout` punya logo header + logo hero + Filament `brandLogo/brandName`; `auth/login` punya logo header marketing + logo hero.
Perbaikan: hapus logo hero di kedua layout, sisakan 1 identitas di header (`x-brand-logo` / marketing nav). Verifikasi: `grep login-layout` hanya dipakai `Filament/Pages/Auth/Login.php`; tidak ada parent/child duplikat lain. Sidebar/topbar/portal/footer/email memakai gradien emerald yang sama; favicon tunggal `favicon.svg` (+ico fallback).

## 4. Dashboard widget
Diaudit: StatsOverview, RevenueChartWidget, KpiOverviewWidget, RecentLeadsTable, PendingInvoicesTable, MyTasksTable, SupportQueueTable, TicketKpiWidget + AccountWidget + DashboardWidgetFilter.
Semua pakai agregat DB real (GROUP BY, bukan N+1), format `number_format(...',','.')`, periode eksplisit (MTD, M Y, 24M). Empty: `—`, `— stabil`, `belum ada pembanding`, + baru `Belum ada data pendapatan → Buat invoice`. Role-aware: revenue hanya owner/admin/accountant via `isVisibleToRole`; tidak ada data lintas role. Tidak ada KPI statis palsu.

## 5. Resource diaudit (37 resource + 10 page + 9 widget)
Clients, Contacts, Contracts, CreditNotes, Currencies, Departments, Discussions, Estimates, ExpenseCategories, Expenses, Goals, Invoices, Items, KbArticles, KbCategories, Leads, LeadSources, LeadStatuses, Milestones, NewsletterSubscribers, Payments, Projects, Proposals, Providers, Surveys, Tasks, TaxRates, TicketPriorities, Tickets, TicketStatuses, TimeEntries, Users, Webhooks, Announcements, BlogCategories, BlogPosts, CalendarEvents, CannedResponses + Pages (AiSettings, AuditLogViewer, Calendar, LeadsKanban, NotificationPreferences, Profile, Settings, TaskGantt, WebhookDeliveries, WebToLeadSnippet) + Widgets. Tidak ada schema/route/policy/business-logic diubah; hanya warna + tabel `indigo-600→emerald-700` agar konsisten.

## 6. Responsive / a11y / performa
- Responsive: header sticky + nav mobile scroll-x (portal), kpi-grid `1fr` ≤640px, rc-canvas 240px mobile, tabel `.table-scroll`, Gantt lazy IntersectionObserver (tidak diubah).
- A11y: skip-link, `role=alert/dialog/img/progressbar`, `aria-label/pressed/invalid/live`, label terasosiasi (`for/id`), focus-visible emerald 2px, `prefers-reduced-motion` sudah ada, kontras emerald-700 (#047857) di atas putih.
- Performa: Alpine publik via Vite lokal (hapus CDN `cdn.jsdelivr.net` di `public/_layout`), Chart/Gantt tetap self-hosted `public/vendor`, Sortable kanban masih CDN (tidak ditambah, ditandai sisa). Build Vite sukses 16.3s.

## 7. Test & build aktual
- `npm run build`: sukses (app 257KB, theme 657KB, marketing.js 54KB Alpine lokal).
- `php artisan test --parallel`: 125 passed / 415 assertions / 47.3s (baseline 2026-10-28; suite saat ini 150 passed / 1122 assertions).
- `vendor/bin/pint --test`: gagal — ratusan file pre-existing (bukan dari perubahan ini; file PHP yang saya sentuh hanya 3 dan tidak menambah kategori baru).
- `vendor/bin/phpstan analyse`: 8 error pre-existing di `MeetingNotesAction::getId()`, `ProviderForm array_values`, `AiReminderMessageService $due_date` — tidak terkait perubahan ini.
- Route smoke: `route:list` OK; tidak ada `.env`/migrasi destruktif dikomit.

## 8. Belum dikerjakan / sisa jujur
- SortableJS kanban masih CDN (`leads-kanban.blade.php`) — ganti ke vendor lokal bila ada waktu (hindari tambah dependensi tanpa audit lisensi/ukuran).
- Error pages masih pakai `cdn.tailwindcss.com` agar bisa render tanpa build — disengaja, hanya warna disatukan.
- Screenshot marketing `public/marketing/screens/*.png` belum diregenerasi setelah UI baru (gunakan `npm run screenshot` setelah deploy staging).
- Skor Lighthouse tidak diukur di lingkungan ini (tanpa browser automation); klaim tidak dibuat.
- `og.svg` masih gradien indigo lama — perlu regenerasi bersama screenshot.

## 10. Addendum — Nol CDN (2026-10-28)
Seluruh dependensi eksternal di `resources/` dihapus; tidak ada lagi fetch ke CDN apa pun:
- SortableJS kanban → drag-and-drop native HTML5 (`leads-kanban.blade.php`), tanpa CSS/JS eksternal, plus dropdown status per kartu untuk touch/keyboard.
- Chart.js (`surveys/results`, `reports/aging-report`) → `asset('vendor/chartjs/chart.umd.min.js')` lokal (sinkron, urutan eksekusi sama seperti sebelumnya).
- Alpine di `pseo/_layout` → `@vite marketing.js` (Alpine lokal).
- Tailwind CDN di `errors/*` + `license/*` → CSS inline mandiri lokal; `errors/403,404,500,503` disederhanakan jadi `@include('errors._layout')`.
- Font `fonts.bunny.net` dihapus dari 5 layout (welcome, public, docs, kb, pseo); halaman Vite (marketing/portal/admin) memakai font self-hosted dari build (`fonts-*.css` + woff lokal, tanpa URL eksternal — terverifikasi di build).
- Sisa `https://` di views hanya JSON-LD `schema.org`, link WhatsApp, namespace SVG, dan link footer vendor — bukan aset yang di-fetch.
- Verifikasi: grep `cdn\.|unpkg|jsdelivr|bunny|googleapis|tailwindcss\.com` di `resources/**/*.blade.php,vue,js` = nol; CSS build hanya berisi komentar lisensi tailwind; `npm run build` sukses; `php artisan test --parallel` 125 passed / 415 assertions (baseline 2026-10-28).

## 10. Addendum 2 — Auth, screenshot, og (2026-10-28 lanjutan)
- `auth/two-factor-challenge.blade.php` rewrite: emerald focus (sebelumnya masih `indigo-500` terlewat), stone palette, brand mark, label + `aria-live`, copy Indonesia.
- Portal Vue `AcceptInvitation` / `InvalidInvitation`: samakan design system Login (stone, gradient emerald, toggle password, toggle `Lihat/Sembunyi`, copy Indonesia, empty-icon states).
- `public/marketing/og.svg`: seluruh gradien indigo/violet → emerald/teal (`#10b981/#0d9488`, bg `#022c22/#064e3b/#134e4a`).
- Screenshot produk diregenerasi dari UI aktual: `node scripts/screenshot.cjs` → 16/16 sukses (dashboard, kanban, invoices, projects, tickets, providers, estimates, reports, 8 gallery) memakai Chromium lokal + data demo yang sudah ada (tanpa `migrate:fresh`, tanpa data palsu baru). Verifikasi visual: dashboard emerald + revenue chart + KPI sparkline; kanban native DnD + dropdown status per kartu.
- Pint pada file PHP yang saya sentuh: `config/app.php` bersih; `AdminPanelProvider.php`, `RevenueChartWidget.php`, `Login.php` gagal pada fixer yang pre-existing (imports/trait-order/`!`-spacing — tidak ada di baris yang saya tambah, diverifikasi). Tidak dijalankan `pint --fix` agar diff tidak melebar ke luar cakupan.
- Baseline tidak berubah pada saat itu: `php artisan test --parallel` 125 passed / 415 assertions; `phpstan` 8 error pre-existing tak tersentuh.

## 10. Addendum 3 — Port design system Tabler/POS Retail (2026-10-28)
Lihat `docs/21-TABLER-PORT-MAP.md` untuk pemetaan lengkap. Ringkasan: POS Retail tidak memakai Tabler CSS asli (verifikasi source) — yang di-port adalah sistem visualnya (token, ikon outline lokal 199 SVG + alias seluruh chrome Filament, sidebar gelap + search, topbar putih, tabel/badge/tombol/form Tabler). Klaim jujur: bukan 100% `@tabler/core` (konflik Bootstrap vs Tailwind v4). Bug portal `@routes`/ziggy diperbaiki, `Login::class` yang dead-code didaftarkan. Build + 125 test hijau, screenshot 16/16 + verifikasi form/login/portal tanpa JS error.

## 10. Addendum 4 — Ikon resource + mobile QA (2026-10-28)
112 pemakaian Heroicon di `app/Filament` dimigrasi ke `tabler-*` (`scripts/map_icons.php`, idempotent; 0 tersisa). Mobile QA: `scripts/screenshot-mobile.cjs` 4/4 OK di viewport iPhone 414px (dashboard, leads, invoices, tickets) tanpa JS error. Desktop 16/16 diregenerasi ulang setelah migrasi ikon.

## 10. Addendum 5 — Migrasi fondasi penuh (2026-10-28)
Seluruh panel admin kini punya padanan Tabler murni di `/t` (37 resource CRUD + dasbor + 7 laporan + kanban/gantt/kalender + audit + deliveries + profil + settings + AI + web-to-lead), dengan browser QA tanpa JS error. Detail + batas eksplisit: `docs/21-TABLER-PORT-MAP.md` §6–§7.

## 10. Addendum 6 — Halaman detail, login Tabler (2026-10-29)
Detail tiket (thread + balasan + ubah status), invoice (item + pembayaran + catat pembayaran → total dihitung ulang observer), diskusi (thread + balasan); login Tabler `/t/login` memakai backend yang sama; judul halaman diperbaiki. Detail: `docs/21-TABLER-PORT-MAP.md` §6–§7.

## 10. Addendum 7 — Penyelesaian migrasi (2026-10-29)
Pertanyaan & jawaban survei, penerapan nota kredit ke invoice, mode read-only generik, prefill form via query, perbaikan judul halaman Tabler, dan screenshot tablet yang hilang diregenerasi ulang. Total suite saat pengerjaan adendum ini: **149 passed / 1117 assertions** (suite saat ini 150 passed / 1122 assertions — verifikasi `php artisan test` 2026-12-02). Detail: `docs/21-TABLER-PORT-MAP.md` §6–§7.

## 11. File utama
Baru: `public/favicon.svg`, `resources/views/components/brand-logo.blade.php`, `docs/20-REDESIGN-REPORT.md`.
Ubah inti: `config/app.php`, `AdminPanelProvider.php`, `RevenueChartWidget.php`, `filament/auth/login-layout.blade.php`, `auth/login.blade.php`, `portal/_layout.blade.php`, `Portal/Dashboard.vue`, `Portal/Login.vue`, `css/app.css`, `css/filament/admin/theme.css`, `public/_layout.blade.php`, `marketing/_layout.blade.php`, + 56 Blade warna.
