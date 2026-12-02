# 21 — Pemetaan Port Design System POS Retail → CRM Office

Tanggal: 2026-10-28. Referensi: `D:\project laravel\pos-retail` (read-only, tidak diubah; ada local-change di luar cakupan desain dan tidak disentuh).

## 1. Temuan utama: POS Retail BUKAN Tabler CSS asli
- Tidak ada `@tabler/core` di `package.json`/lock, tidak ada `vendor/tabler`, tidak ada `tabler*.css`, tidak ada CDN Tabler.
- Yang ada: **Tailwind v4 + Filament 5 yang di-tema ulang agar terlihat seperti Tabler**:
  - `resources/css/tabler/tokens.css` (175 baris) — token + utilitas `.tb-*`, palet spek Tabler `#206bc4/#2fb344/#f59f00/#d63939`.
  - `resources/css/filament/admin/theme.css` (1340 baris) — sidebar navy `#0B2854`, topbar putih 56px, tabel radius 10 + header uppercase 11px, badge pill, tombol flat radius 8, form radius 8 + focus ring, page header 22px/800, stats tabular, split login navy, laporan `.rp-*`, responsif + touch + print + reduced-motion.
  - `app/Support/TablerIcons.php` (378 baris) + `TablerFilamentIcons.php` (200 baris) + `resources/svg/tabler/*.svg` (199 file) + `components/ti.blade.php` — ikon outline stroke-2 lokal + alias seluruh chrome Filament. Diregistrasi di `AppServiceProvider::boot()`.
  - Override `resources/views/vendor/filament-panels/livewire/sidebar.blade.php` — blok pencarian menu client-side (`.fi-sidebar-search`).
- Konsekuensi untuk klaim "100% Tabler": `@tabler/core` asli berbasis Bootstrap 5 → konflik fatal dengan Tailwind v4 preflight + Filament 5 + Livewire/Alpine. POS sendiri memilih theme-extension. CRM mengikuti keputusan yang sama (risiko terendah, sesuai instruksi §C). Yang di-port = **sistem visual Tabler (token, geometri, ikon, pola komponen)**, bukan file CSS Tabler asli. Bagian yang benar-benar "Tabler": token + ikon + pola; selebihnya default Filament yang di-skin.

## 2. Peta file acuan → tujuan
| Acuan (pos-retail) | Tujuan (crmoffice) | Catatan adaptasi |
|---|---|---|
| `resources/css/tabler/tokens.css` | `resources/css/tabler/tokens.css` (baru) | Primary emerald `#059669` (identitas CRM), semantik/muted/border/bg ikut spek Tabler; utilitas `.tb-*` sama |
| `resources/css/filament/admin/theme.css` | tambah ke `resources/css/filament/admin/theme.css` | Sidebar gelap hijau-hitam + item aktif emerald; topbar putih solid 56px; tabel/badge/tombol/form/header/stats ala POS; search, pagination, modal-mobile, touch |
| `app/Support/TablerIcons.php` | `app/Support/TablerIcons.php` (salin) | Namespace sama, tanpa perubahan |
| `app/Support/TablerFilamentIcons.php` | `app/Support/TablerFilamentIcons.php` (salin) | Tanpa perubahan; alias Filament v5 kompatibel |
| `resources/svg/tabler/*.svg` (199) | `resources/svg/tabler/*.svg` (salin) | Aset lokal, tanpa package |
| `resources/views/components/ti.blade.php` | `resources/views/components/ti.blade.php` (salin) | `<x-ti name=...>` |
| `AppServiceProvider::boot` → `TablerFilamentIcons::boot()` | tambah 1 baris di CRM `AppServiceProvider::boot()` | Di dalam try/catch agar boot tidak pernah gagal |
| `views/vendor/.../livewire/sidebar.blade.php` (blok search) | sisipkan blok sama ke override CRM | File override CRM sudah ada (storage-fix); hanya tambah blok search + CSS |
| `vite.config fonts bunny` | tidak di-port | CRM sudah self-host via plugin yang sama |
| `pos/index.blade.php` (kasir), `portal/layout`, `QuickActionsWidget` | TIDAK di-port | Fitur/domain POS, bukan sistem desain |
| `.rp-*` (laporan glass) | TIDAK di-port | Gaya glass/futuristik bertentangan dengan brief "hindari glassmorphism" CRM |

## 3. Yang tetap default Filament (di-skin via CSS)
Tabel, pagination, form, modal, toast/notifikasi, relation manager — sama seperti POS: tidak ada komponen custom, hanya CSS + ikon.

## 4. Risiko & mitigasi
- `FilamentIcon::register` global → ikon fallback bila nama tak terpetakan: `TablerIcons::filamentSvg` hanya dipakai bila dipanggil; `register()` memetakan alias ke `tabler-*` yang semuanya ada di `resources/svg`. Mitigasi: verifikasi via `php artisan test` + screenshot dashboard/list/form/modal.
- Override sidebar Blade bisa basi saat upgrade Filament: perubahan hanya blok search terisolasi + sudah ada preseden storage-fix di repo ini.
- Sidebar gelap = perubahan visual terbesar: pertahankan sebagai default (konsisten POS), dark-mode tetap didukung.

## 5. Hasil implementasi (diverifikasi)
- `resources/css/tabler/tokens.css` (baru) + import di `app.css` & `theme.css`: variabel + utilitas `.tb-*`, primary emerald.
- `app/Support/TablerIcons.php` + `TablerFilamentIcons.php` + `resources/svg/tabler/*.svg` (199) + `components/ti.blade.php`: disalin 1:1 dari acuan; registrasi di `AppServiceProvider::boot()` dalam try/catch. Verifikasi visual: ikon outline Tabler tampil di sidebar nav, header aksi form, sort tabel, dan toggle password login.
- `theme.css`: sidebar gelap + item aktif emerald + label grup muted + search menu, topbar putih solid 56px, tabel radius-10 + header uppercase + hover emerald-soft, badge pill 11px, tombol flat emerald radius-8, form radius-8 + focus ring, page header 22px/800, stats 22px tabular + aturan 4-kolom, modal mobile, touch target, print & reduced-motion tetap ada.
- Override `vendor/.../livewire/sidebar.blade.php`: blok search client-side (hasil: "Cari menu…" tampil & berfungsi di screenshot).
- Login admin: daftarkan `Login::class` yang sebelumnya tidak terpakai (`->login()` default) ke `->login(Login::class)` + muat theme CSS di layout → split emerald + 1 logo + form ter-style (screenshot). Tanpa ini, file `login-layout` adalah dead code.
- Bug nyata ditemukan & diperbaiki: `@routes`/ziggy tidak terinstal → `route()` JS undefined → form portal Inertia mati saat submit. Ganti ke path literal di 4 file Vue + hapus `@routes` dari `app.blade.php`. Tidak tambah dependensi.
- Screenshot diregenerasi dari UI aktual: 16/16 OK + verifikasi form edit invoice, login, portal tanpa JS error.
- Build sukses; `php artisan test --parallel` 125 passed / 415 assertions; grep CDN di `resources` = nol; tidak ada `.env`/migrasi/secret dikomit; pos-retail tidak diubah (statusnya sama seperti awal audit).

## 6. Migrasi fondasi Tabler murni (SELESAI — pilot + rollout penuh)
Panel paralel `/t` 100% komponen Tabler asli (bukan tema-ulang). Pilot: 1 resource (Klien, controller khusus — dipertahankan):
- Aset: `@tabler/core@1.7.1` (MIT) diunduh sekali via `scripts/vendor_tabler.php` ke `public/vendor/tabler/{css,js}` (683KB + 148KB, **nol referensi eksternal** — hanya komentar lisensi). Tidak lewat npm (menghindari konflik preflight Tailwind) dan tidak lewat CDN.
- Layout `resources/views/tabler/_layout.blade.php`: murni Tabler (navbar dark, page header, page-body, footer, dropdown user, mobile collapse) + override `--tblr-primary` emerald. **Tidak memuat Tailwind sama sekali** agar tidak konflik preflight Bootstrap Tabler.
- Rute `/t/*` (proteksi `auth` + 2FA, tanpa menyentuh Filament yang tetap jalan berdampingan).

Rollout penuh (39 resource + halaman operasional — semua terverifikasi):
- **37/37 resource CRUD + 2 resource survei** (pertanyaan survei CRUD penuh; jawaban survei read-only dengan detail per responden) di `/t/r/{resource}` via `CrudController` generik + `Registry` (kolom, filter, sort, form, validasi, opsi relasi, item invoice + hitung ulang via observer, upload file, hash password, slug otomatis, token publik otomatis, normalisasi URL, proteksi secret, sinkron M2M, mode read-only).
- **Dasbor** `/t` (KPI + data terbaru, role-aware), **7 laporan** (`/t/reports/*`: penjualan, umur piutang, prospek, waktu, tiket, profitabilitas, beban) dengan grafik Chart.js lokal, **kanban + gantt + kalender**, **audit log + webhook deliveries** (read-only, owner/admin), **profil + preferensi notifikasi**, **pengaturan** (non-rahasia), **pengaturan AI** (daftar + toggle; kunci hanya via Filament), **web-to-lead** (endpoint + snippet).
- **Halaman detail + aksi**: tiket (thread + balasan + ubah status cepat), invoice (item + pembayaran + catat pembayaran + **terapkan nota kredit** dengan validasi sisa/status/mata uang, `applied_total` otomatis, status jadi `applied` bila lunas), diskusi (thread + balasan), survei (daftar jawaban per responden). Tombol "Lihat" di tabel bila tersedia.
- **Login Tabler** (`/t/login`): tampilan Tabler murni memakai backend `LoginController` yang sama (tanpa logika auth baru, tanpa risiko lockout).
- Test: `TablerClientsTest` (7, pilot) + `TablerCrudTest` (loop seluruh resource: tamu, 403, validasi, CRUD penuh incl. soft-delete, read-only) + `TablerPagesTest` (otorisasi laporan, kanban/gantt move, kalender, audit, profil, settings, AI toggle, webtolead, invoice+items, detail+balasan+catat bayar, terapkan nota kredit, pertanyaan & jawaban survei). Total suite: **149 passed / 1117 assertions**.
- Browser QA: dasbor, list, form, detail tiket/invoice/diskusi, laporan, kanban, gantt, kalender, settings, AI, web-to-lead, profil + tablet 768px (`scripts/verify-tpoc.cjs`, `verify-tall.cjs`, `verify-tdetail.cjs`, `verify-tablet.cjs`) — nol JS error, semua aset lokal. File PNG tablet tersimpan di `public/marketing/screens/`.
- PRE-EXISTING BUG yang diperbaiki saat migrasi (terbukti merusak Filament juga): `DispatchWebhookForEvent@handleTaskAssigned` pluck ambigu; survei Filament tanpa `audience` (wajib DB).

## 7. Yang jujur belum 100% (batas eksplisit)
- Panel `/t` 100% komponen `@tabler/core` asli (terverifikasi source + screenshot). Yang BUKAN Tabler: halaman auth Filament (login split/2FA/reset — halaman `/t/login` Tabler memakai backend yang sama), halaman publik/portal/marketing (tetap Tailwind + token `.tb-*`; mengganti ke Bootstrap akan merusak CSS yang sudah terverifikasi), dan sub-fitur dalam yang tersisa (alokasi payment ke multi-invoice sekaligus, recurring lanjutan, custom fields dinamis, detail hasil survei agregat, lampiran file) — tetap di Filament dan berfungsi. Tidak ada tombol mati di panel Tabler: yang belum dimigrasi tidak ditampilkan di sana.
- Panel Filament lama berjalan berdampingan sebagai fallback; tidak ada business logic yang dihapus.
- Ikon: **nol string `heroicon` tersisa** di `app/` maupun `resources/views` (112 pemakaian dimigrasi via `scripts/map_icons.php` + 9 entri suplemen); alias chrome Filament + ikon outline lokal terverifikasi di screenshot.
- Responsif: verifikasi visual desktop 1680px, mobile 414px (4/4 OK), dan tablet 768px (dasbor, tiket, kanban) — semua tanpa JS error.
- Pint `--test` dan phpstan masih melaporkan temuan pre-existing yang tidak terkait perubahan ini (tidak di-fix massal agar diff tetap fokus).
- `FilamentIcon::register` global + override sidebar Blade bisa basi saat upgrade Filament: perubahan terisolasi (blok search, alias ikon) + sudah ada preseden storage-fix di repo ini.
