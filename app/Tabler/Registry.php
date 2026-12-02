<?php

namespace App\Tabler;

use App\Models;
use App\Models\CreditNote;
use Illuminate\Support\Facades\Gate;

/**
 * Satu-satunya sumber kebenaran panel Tabler: daftar resource, kolom,
 * filter, form, dan opsi. Dipakai oleh CrudController, navigasi,
 * dashboard, dan test generik.
 */
class Registry
{
    public static function all(): array
    {
        return [
            'clients' => [
                'custom' => true, // ditangani ClientController khusus (PoC)
                'model' => Models\Client::class,
                'title' => 'Klien', 'pretitle' => 'Master Data', 'icon' => 'building', 'group' => 'Master Data',
            ],
            'contacts' => [
                'model' => Models\Contact::class,
                'title' => 'Kontak', 'pretitle' => 'Master Data', 'icon' => 'users', 'group' => 'Master Data',
                'search' => ['first_name', 'last_name', 'email', 'phone', 'client.company_name'],
                'sorts' => ['first_name', 'created_at'],
                'with' => ['client'], 'counts' => [],
                'columns' => [
                    ['key' => 'first_name', 'label' => 'Nama', 'type' => 'text', 'sub' => 'position'],
                    ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
                    ['key' => 'client.company_name', 'label' => 'Klien', 'type' => 'text'],
                    ['key' => 'is_primary', 'label' => 'Utama', 'type' => 'bool'],
                    ['key' => 'portal_access', 'label' => 'Portal', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Kontak', 'fields' => [
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'required|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->pluck('company_name', 'id')],
                        ['name' => 'first_name', 'label' => 'Nama depan', 'type' => 'text', 'rules' => 'required|string|max:180'],
                        ['name' => 'last_name', 'label' => 'Nama belakang', 'type' => 'text', 'rules' => 'nullable|string|max:180'],
                        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:255'],
                        ['name' => 'phone', 'label' => 'Telepon', 'type' => 'tel', 'rules' => 'nullable|string|max:40'],
                        ['name' => 'position', 'label' => 'Jabatan', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                        ['name' => 'locale', 'label' => 'Bahasa', 'type' => 'select', 'rules' => 'required|in:id,en', 'options' => ['id' => 'Indonesia', 'en' => 'English'], 'default' => 'id'],
                        ['name' => 'is_primary', 'label' => 'Kontak utama', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'portal_access', 'label' => 'Akses portal', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'receives_invoice_emails', 'label' => 'Terima email invoice', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'receives_ticket_emails', 'label' => 'Terima email tiket', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'receives_project_emails', 'label' => 'Terima email proyek', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'password', 'label' => 'Password portal (kosongkan bila tak diubah)', 'type' => 'password', 'rules' => 'nullable|string|min:8'],
                    ],
                ]],
                'hash' => ['password'],
                'sample' => fn () => ['client_id' => Models\Client::factory()->create()->id, 'first_name' => 'Budi '.uniqid(), 'locale' => 'id', 'email' => 'budi'.uniqid().'@x.id'],
            ],
            'leads' => [
                'model' => Models\Lead::class,
                'title' => 'Prospek', 'pretitle' => 'CRM', 'icon' => 'sparkles', 'group' => 'CRM',
                'search' => ['name', 'company', 'email', 'phone'],
                'filters' => ['lead_status_id' => ['label' => 'Status', 'options' => fn () => Models\LeadStatus::orderBy('order')->pluck('name', 'id')], 'lead_source_id' => ['label' => 'Sumber', 'options' => fn () => Models\LeadSource::where('is_active', true)->pluck('name', 'id')]],
                'sorts' => ['name', 'estimated_value', 'created_at'],
                'with' => ['status', 'source', 'assignedTo'], 'counts' => [],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'sub' => 'company'],
                    ['key' => 'status.name', 'label' => 'Status', 'type' => 'badge', 'map' => []],
                    ['key' => 'source.name', 'label' => 'Sumber', 'type' => 'text'],
                    ['key' => 'assignedTo.name', 'label' => 'Sales', 'type' => 'text'],
                    ['key' => 'estimated_value', 'label' => 'Nilai', 'type' => 'money'],
                ],
                'sections' => [[
                    'title' => 'Prospek', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:180'],
                        ['name' => 'company', 'label' => 'Perusahaan', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:255'],
                        ['name' => 'phone', 'label' => 'Telepon', 'type' => 'tel', 'rules' => 'nullable|string|max:40'],
                        ['name' => 'website', 'label' => 'Website', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                        ['name' => 'lead_status_id', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|exists:lead_statuses,id', 'options' => fn () => Models\LeadStatus::orderBy('order')->pluck('name', 'id')],
                        ['name' => 'lead_source_id', 'label' => 'Sumber', 'type' => 'select', 'rules' => 'nullable|exists:lead_sources,id', 'options' => fn () => Models\LeadSource::where('is_active', true)->pluck('name', 'id')],
                        ['name' => 'assigned_to', 'label' => 'Sales', 'type' => 'select', 'rules' => 'nullable|exists:users,id', 'options' => fn () => Models\User::where('is_active', true)->orderBy('name')->pluck('name', 'id')],
                        ['name' => 'estimated_value', 'label' => 'Estimasi nilai (Rp)', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'nullable|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'expected_close', 'label' => 'Perkiraan deal', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'city', 'label' => 'Kota', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                        ['name' => 'country', 'label' => 'Negara (2 huruf)', 'type' => 'text', 'rules' => 'nullable|string|max:2'],
                        ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ],
                ]],
                'normalize_url' => ['website'],
                'sample' => fn () => ['name' => 'Prospek '.uniqid(), 'lead_status_id' => Models\LeadStatus::firstOrCreate(['name' => 'Baru'], ['order' => 0])->id],
            ],
            'lead_sources' => [
                'model' => Models\LeadSource::class,
                'title' => 'Sumber Prospek', 'pretitle' => 'Master Data', 'icon' => 'world', 'group' => 'Master Data',
                'search' => ['name'], 'sorts' => ['order', 'name'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                    ['key' => 'order', 'label' => 'Urut', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Sumber prospek', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'required|numeric', 'default' => 0],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Sumber '.uniqid(), 'order' => 0],
            ],
            'lead_statuses' => [
                'model' => Models\LeadStatus::class,
                'title' => 'Status Prospek', 'pretitle' => 'Master Data', 'icon' => 'flag', 'group' => 'Master Data',
                'search' => ['name'], 'sorts' => ['order', 'name'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'color', 'label' => 'Warna', 'type' => 'color'],
                    ['key' => 'is_won', 'label' => 'Menang', 'type' => 'bool'],
                    ['key' => 'is_lost', 'label' => 'Kalah', 'type' => 'bool'],
                    ['key' => 'order', 'label' => 'Urut', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Status prospek', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'color', 'label' => 'Warna', 'type' => 'color', 'rules' => 'required|string|max:20', 'default' => '#3b82f6'],
                        ['name' => 'is_won', 'label' => 'Tahap menang', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'is_lost', 'label' => 'Tahap kalah', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'required|numeric', 'default' => 0],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Status '.uniqid(), 'color' => '#3b82f6', 'order' => 0],
            ],
            'items' => [
                'model' => Models\Item::class,
                'title' => 'Item', 'pretitle' => 'Master Data', 'icon' => 'package', 'group' => 'Master Data',
                'search' => ['name', 'sku', 'unit'], 'sorts' => ['name', 'default_price'],
                'with' => ['defaultTaxRate', 'currency'], 'counts' => [],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'sub' => 'sku'],
                    ['key' => 'default_price', 'label' => 'Harga', 'type' => 'money'],
                    ['key' => 'defaultTaxRate.name', 'label' => 'Pajak', 'type' => 'text'],
                    ['key' => 'unit', 'label' => 'Satuan', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Item', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'default_price', 'label' => 'Harga default', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'nullable|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'default_tax_rate_id', 'label' => 'Pajak default', 'type' => 'select', 'rules' => 'nullable|exists:tax_rates,id', 'options' => fn () => Models\TaxRate::orderBy('name')->pluck('name', 'id')],
                        ['name' => 'unit', 'label' => 'Satuan', 'type' => 'text', 'rules' => 'nullable|string|max:40'],
                        ['name' => 'sku', 'label' => 'SKU', 'type' => 'text', 'rules' => 'nullable|string|max:80'],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Item '.uniqid(), 'default_price' => 10000],
            ],
            'currencies' => [
                'model' => Models\Currency::class,
                'title' => 'Mata Uang', 'pretitle' => 'Master Data', 'icon' => 'currency-dollar', 'group' => 'Master Data',
                'search' => ['code', 'name', 'symbol'], 'sorts' => ['code'],
                'columns' => [
                    ['key' => 'code', 'label' => 'Kode', 'type' => 'badge'],
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'sub' => 'symbol'],
                    ['key' => 'exchange_rate', 'label' => 'Kurs', 'type' => 'text'],
                    ['key' => 'is_base', 'label' => 'Basis', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Mata uang', 'fields' => [
                        ['name' => 'code', 'label' => 'Kode', 'type' => 'text', 'rules' => 'required|string|max:10'],
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:80'],
                        ['name' => 'symbol', 'label' => 'Simbol', 'type' => 'text', 'rules' => 'required|string|max:10'],
                        ['name' => 'exchange_rate', 'label' => 'Kurs', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 1],
                        ['name' => 'is_base', 'label' => 'Mata uang basis', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'decimal_separator', 'label' => 'Pemisah desimal', 'type' => 'text', 'rules' => 'required|string|max:5', 'default' => ','],
                        ['name' => 'thousand_separator', 'label' => 'Pemisah ribuan', 'type' => 'text', 'rules' => 'required|string|max:5', 'default' => '.'],
                    ],
                ]],
                'sample' => fn () => ['code' => 'X'.substr(uniqid(), -5), 'name' => 'Mata '.uniqid(), 'symbol' => 'X', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'],
            ],
            'tax_rates' => [
                'model' => Models\TaxRate::class,
                'title' => 'Tarif Pajak', 'pretitle' => 'Master Data', 'icon' => 'receipt', 'group' => 'Master Data',
                'search' => ['name'], 'sorts' => ['name', 'percentage'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'percentage', 'label' => 'Persen', 'type' => 'text'],
                    ['key' => 'is_compound', 'label' => 'Majemuk', 'type' => 'bool'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Tarif pajak', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:120'],
                        ['name' => 'percentage', 'label' => 'Persentase', 'type' => 'number', 'rules' => 'required|numeric|min:0|max:100'],
                        ['name' => 'is_compound', 'label' => 'Pajak majemuk', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Pajak '.uniqid(), 'percentage' => 11],
            ],
            'ticket_priorities' => [
                'model' => Models\TicketPriority::class,
                'title' => 'Prioritas Tiket', 'pretitle' => 'Master Data', 'icon' => 'flag', 'group' => 'Master Data',
                'search' => ['name'], 'sorts' => ['order', 'name'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'badge'],
                    ['key' => 'color', 'label' => 'Warna', 'type' => 'color'],
                    ['key' => 'response_minutes_sla', 'label' => 'SLA respons (mnt)', 'type' => 'text'],
                    ['key' => 'resolve_minutes_sla', 'label' => 'SLA selesai (mnt)', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Prioritas tiket', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:80'],
                        ['name' => 'color', 'label' => 'Warna', 'type' => 'color', 'rules' => 'required|string|max:20', 'default' => '#6b7280'],
                        ['name' => 'response_minutes_sla', 'label' => 'SLA respons (menit)', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'resolve_minutes_sla', 'label' => 'SLA selesai (menit)', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'required|numeric', 'default' => 0],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Prioritas '.uniqid(), 'color' => '#6b7280', 'order' => 0],
            ],
            'ticket_statuses' => [
                'model' => Models\TicketStatus::class,
                'title' => 'Status Tiket', 'pretitle' => 'Master Data', 'icon' => 'check', 'group' => 'Master Data',
                'search' => ['name'], 'sorts' => ['order', 'name'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'badge'],
                    ['key' => 'color', 'label' => 'Warna', 'type' => 'color'],
                    ['key' => 'is_open', 'label' => 'Terbuka', 'type' => 'bool'],
                    ['key' => 'is_resolved', 'label' => 'Selesai', 'type' => 'bool'],
                    ['key' => 'order', 'label' => 'Urut', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Status tiket', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:80'],
                        ['name' => 'color', 'label' => 'Warna', 'type' => 'color', 'rules' => 'required|string|max:20', 'default' => '#3b82f6'],
                        ['name' => 'is_open', 'label' => 'Status terbuka', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'is_resolved', 'label' => 'Status selesai', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'required|numeric', 'default' => 0],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Status '.uniqid(), 'color' => '#3b82f6', 'order' => 0],
            ],
            'departments' => [
                'model' => Models\Department::class,
                'title' => 'Departemen', 'pretitle' => 'Master Data', 'icon' => 'building', 'group' => 'Master Data',
                'search' => ['name', 'email_pipe'], 'sorts' => ['name'],
                'with' => ['defaultAssignee'], 'counts' => [],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'email_pipe', 'label' => 'Email pipe', 'type' => 'text'],
                    ['key' => 'defaultAssignee.name', 'label' => 'Penanggung jawab', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Departemen', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:120'],
                        ['name' => 'email_pipe', 'label' => 'Email pipe', 'type' => 'email', 'rules' => 'nullable|email|max:255'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'default_assignee_id', 'label' => 'Penanggung jawab default', 'type' => 'select', 'rules' => 'nullable|exists:users,id', 'options' => fn () => Models\User::where('is_active', true)->orderBy('name')->pluck('name', 'id')],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Dept '.uniqid()],
            ],
            'expense_categories' => [
                'model' => Models\ExpenseCategory::class,
                'title' => 'Kategori Beban', 'pretitle' => 'Master Data', 'icon' => 'folder', 'group' => 'Master Data',
                'search' => ['name'], 'sorts' => ['name'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Kategori beban', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:120'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Kategori '.uniqid()],
            ],
            'estimates' => [
                'model' => Models\Estimate::class,
                'title' => 'Estimasi', 'pretitle' => 'Penjualan', 'icon' => 'file-description', 'group' => 'Penjualan',
                'search' => ['number', 'client.company_name'], 'sorts' => ['estimate_date', 'total', 'created_at'],
                'filters' => ['status' => ['label' => 'Status', 'options' => ['Draf' => 'draft', 'Terkirim' => 'sent', 'Disetujui' => 'accepted', 'Ditolak' => 'declined', 'Kedaluwarsa' => 'expired']]],
                'with' => ['client', 'currency'], 'counts' => [],
                'columns' => [
                    ['key' => 'number', 'label' => 'Nomor', 'type' => 'text'],
                    ['key' => 'client.company_name', 'label' => 'Klien', 'type' => 'text'],
                    ['key' => 'estimate_date', 'label' => 'Tanggal', 'type' => 'date'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'money'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                ],
                'sections' => [[
                    'title' => 'Estimasi', 'fields' => [
                        ['name' => 'number', 'label' => 'Nomor', 'type' => 'text', 'rules' => 'required|string|max:40'],
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'required|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->pluck('company_name', 'id')],
                        ['name' => 'estimate_date', 'label' => 'Tanggal estimasi', 'type' => 'date', 'rules' => 'required|date'],
                        ['name' => 'expiry_date', 'label' => 'Berlaku sampai', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'required|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'subtotal', 'label' => 'Subtotal', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
                        ['name' => 'discount_total', 'label' => 'Diskon', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
                        ['name' => 'tax_total', 'label' => 'Pajak', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
                        ['name' => 'total', 'label' => 'Total', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
                        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|in:draft,sent,accepted,declined,expired', 'options' => ['draft' => 'Draf', 'sent' => 'Terkirim', 'accepted' => 'Disetujui', 'declined' => 'Ditolak', 'expired' => 'Kedaluwarsa'], 'default' => 'draft'],
                        ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'terms', 'label' => 'Syarat', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ],
                ]],
                'sample' => fn () => ['number' => 'EST-'.uniqid(), 'client_id' => Models\Client::factory()->create()->id, 'estimate_date' => now()->toDateString(), 'currency_id' => Models\Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'])->id, 'subtotal' => 0, 'discount_total' => 0, 'tax_total' => 0, 'total' => 0, 'status' => 'draft'],
            ],
            'proposals' => [
                'model' => Models\Proposal::class,
                'title' => 'Proposal', 'pretitle' => 'Penjualan', 'icon' => 'file-description', 'group' => 'Penjualan',
                'search' => ['number', 'subject'], 'sorts' => ['open_until', 'total', 'created_at'],
                'filters' => ['status' => ['label' => 'Status', 'options' => ['Draf' => 'draft', 'Terkirim' => 'sent', 'Disetujui' => 'accepted', 'Ditolak' => 'declined']]],
                'with' => ['client', 'lead', 'currency'], 'counts' => [],
                'columns' => [
                    ['key' => 'number', 'label' => 'Nomor', 'type' => 'text'],
                    ['key' => 'subject', 'label' => 'Subjek', 'type' => 'text'],
                    ['key' => 'client.company_name', 'label' => 'Klien', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'money'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                ],
                'sections' => [[
                    'title' => 'Proposal', 'fields' => [
                        ['name' => 'number', 'label' => 'Nomor', 'type' => 'text', 'rules' => 'required|string|max:40'],
                        ['name' => 'subject', 'label' => 'Subjek', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'nullable|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->pluck('company_name', 'id')],
                        ['name' => 'lead_id', 'label' => 'Prospek', 'type' => 'select', 'rules' => 'nullable|exists:leads,id', 'options' => fn () => Models\Lead::orderBy('name')->limit(500)->pluck('name', 'id')],
                        ['name' => 'content', 'label' => 'Isi proposal', 'type' => 'textarea', 'rules' => 'required|string'],
                        ['name' => 'total', 'label' => 'Total', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'required|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'open_until', 'label' => 'Berlaku sampai', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|in:draft,sent,accepted,declined', 'options' => ['draft' => 'Draf', 'sent' => 'Terkirim', 'accepted' => 'Disetujui', 'declined' => 'Ditolak'], 'default' => 'draft'],
                    ],
                ]],
                'sample' => fn () => ['number' => 'PRO-'.uniqid(), 'subject' => 'Proposal '.uniqid(), 'content' => 'Isi proposal', 'total' => 0, 'currency_id' => Models\Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'])->id, 'status' => 'draft'],
            ],
            'contracts' => [
                'model' => Models\Contract::class,
                'title' => 'Kontrak', 'pretitle' => 'Penjualan', 'icon' => 'file-check', 'group' => 'Penjualan',
                'search' => ['number', 'subject'], 'sorts' => ['start_date', 'end_date', 'created_at'],
                'filters' => ['status' => ['label' => 'Status', 'options' => ['Draf' => 'draft', 'Aktif' => 'active', 'Selesai' => 'completed', 'Batal' => 'cancelled']]],
                'with' => ['client', 'currency'], 'counts' => [],
                'columns' => [
                    ['key' => 'number', 'label' => 'Nomor', 'type' => 'text'],
                    ['key' => 'subject', 'label' => 'Subjek', 'type' => 'text'],
                    ['key' => 'client.company_name', 'label' => 'Klien', 'type' => 'text'],
                    ['key' => 'start_date', 'label' => 'Mulai', 'type' => 'date'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                ],
                'sections' => [[
                    'title' => 'Kontrak', 'fields' => [
                        ['name' => 'number', 'label' => 'Nomor', 'type' => 'text', 'rules' => 'required|string|max:40'],
                        ['name' => 'subject', 'label' => 'Subjek', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'required|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->pluck('company_name', 'id')],
                        ['name' => 'content', 'label' => 'Isi kontrak', 'type' => 'textarea', 'rules' => 'required|string'],
                        ['name' => 'start_date', 'label' => 'Tanggal mulai', 'type' => 'date', 'rules' => 'required|date'],
                        ['name' => 'end_date', 'label' => 'Tanggal berakhir', 'type' => 'date', 'rules' => 'nullable|date|after_or_equal:start_date'],
                        ['name' => 'contract_value', 'label' => 'Nilai kontrak', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'required|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|in:draft,active,completed,cancelled', 'options' => ['draft' => 'Draf', 'active' => 'Aktif', 'completed' => 'Selesai', 'cancelled' => 'Batal'], 'default' => 'draft'],
                        ['name' => 'notify_expiry_days_before', 'label' => 'Ingatkan H- (hari)', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 14],
                    ],
                ]],
                'sample' => fn () => ['number' => 'CTR-'.uniqid(), 'subject' => 'Kontrak '.uniqid(), 'client_id' => Models\Client::factory()->create()->id, 'content' => 'Isi kontrak', 'start_date' => now()->toDateString(), 'currency_id' => Models\Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'])->id, 'status' => 'draft', 'notify_expiry_days_before' => 14],
            ],
            'invoices' => [
                'model' => Models\Invoice::class,
                'title' => 'Faktur', 'pretitle' => 'Penjualan', 'icon' => 'receipt', 'group' => 'Penjualan',
                'search' => ['number', 'client.company_name'], 'sorts' => ['invoice_date', 'due_date', 'total', 'created_at'],
                'filters' => ['status' => ['label' => 'Status', 'options' => ['Draf' => 'draft', 'Terkirim' => 'sent', 'Sebagian' => 'partial', 'Lunas' => 'paid', 'Jatuh tempo' => 'overdue', 'Batal' => 'void']]],
                'with' => ['client', 'currency'], 'counts' => ['items', 'payments'],
                'detail' => ['view' => 'tabler.crud.invoices_show', 'with' => ['client', 'currency', 'project', 'items.item', 'items.taxRate', 'payments', 'creditNotes'], 'data' => fn ($row) => ['openCredits' => CreditNote::where('status', 'open')->where('currency_id', $row->currency_id)->whereRaw('applied_total < total')->orderBy('issue_date')->limit(100)->get()]],
                'columns' => [
                    ['key' => 'number', 'label' => 'Nomor', 'type' => 'text'],
                    ['key' => 'client.company_name', 'label' => 'Klien', 'type' => 'text'],
                    ['key' => 'invoice_date', 'label' => 'Tanggal', 'type' => 'date'],
                    ['key' => 'due_date', 'label' => 'Jatuh tempo', 'type' => 'date'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'money'],
                    ['key' => 'balance_due', 'label' => 'Sisa', 'type' => 'money'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                ],
                'sections' => [[
                    'title' => 'Faktur', 'fields' => [
                        ['name' => 'number', 'label' => 'Nomor', 'type' => 'text', 'rules' => 'required|string|max:40|unique:invoices,number,{id}'],
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'required|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->pluck('company_name', 'id')],
                        ['name' => 'project_id', 'label' => 'Proyek', 'type' => 'select', 'rules' => 'nullable|exists:projects,id', 'options' => fn () => Models\Project::orderBy('name')->limit(500)->pluck('name', 'id')],
                        ['name' => 'invoice_date', 'label' => 'Tanggal faktur', 'type' => 'date', 'rules' => 'required|date'],
                        ['name' => 'due_date', 'label' => 'Jatuh tempo', 'type' => 'date', 'rules' => 'required|date'],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'required|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|in:draft,sent,partial,paid,overdue,void', 'options' => ['draft' => 'Draf', 'sent' => 'Terkirim', 'partial' => 'Sebagian', 'paid' => 'Lunas', 'overdue' => 'Jatuh tempo', 'void' => 'Batal'], 'default' => 'draft'],
                        ['name' => 'discount_total', 'label' => 'Diskon', 'type' => 'number', 'rules' => 'nullable|numeric|min:0', 'default' => 0],
                        ['name' => 'is_recurring', 'label' => 'Berulang', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'recurring_period', 'label' => 'Periode berulang', 'type' => 'select', 'rules' => 'nullable|in:daily,weekly,monthly,quarterly,yearly', 'options' => ['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'quarterly' => 'Triwulan', 'yearly' => 'Tahunan']],
                        ['name' => 'next_recurring_date', 'label' => 'Berulang berikutnya', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'terms', 'label' => 'Syarat', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ],
                ]],
                'items' => [
                    'relation' => 'items', 'model' => Models\InvoiceItem::class, 'fk' => 'invoice_id',
                    'fields' => [
                        ['name' => 'item_id', 'label' => 'Item', 'type' => 'select', 'rules' => 'nullable|exists:items,id', 'options' => fn () => Models\Item::where('is_active', true)->orderBy('name')->pluck('name', 'id')],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'text', 'rules' => 'required|string|max:500'],
                        ['name' => 'quantity', 'label' => 'Qty', 'type' => 'number', 'rules' => 'required|numeric|min:0'],
                        ['name' => 'unit_price', 'label' => 'Harga', 'type' => 'number', 'rules' => 'required|numeric|min:0'],
                        ['name' => 'tax_rate_id', 'label' => 'Pajak', 'type' => 'select', 'rules' => 'nullable|exists:tax_rates,id', 'options' => fn () => Models\TaxRate::where('is_active', true)->orderBy('name')->pluck('name', 'id')],
                        ['name' => 'discount_pct', 'label' => 'Diskon %', 'type' => 'number', 'rules' => 'nullable|numeric|min:0|max:100'],
                    ],
                ],
                'defaults' => ['number' => '__peek:invoice'],
                'sample' => fn () => ['number' => 'INV-'.uniqid(), 'client_id' => Models\Client::factory()->create()->id, 'invoice_date' => now()->toDateString(), 'due_date' => now()->addDays(14)->toDateString(), 'currency_id' => Models\Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'])->id, 'status' => 'draft'],
            ],
            'payments' => [
                'model' => Models\Payment::class,
                'title' => 'Pembayaran', 'pretitle' => 'Penjualan', 'icon' => 'cash', 'group' => 'Penjualan',
                'search' => ['transaction_id', 'method', 'invoice.number'], 'sorts' => ['paid_at', 'amount', 'created_at'],
                'filters' => ['status' => ['label' => 'Status', 'options' => ['Selesai' => 'completed', 'Tertunda' => 'pending', 'Gagal' => 'failed', 'Dikembalikan' => 'refunded']]],
                'with' => ['invoice', 'currency'], 'counts' => [],
                'columns' => [
                    ['key' => 'invoice.number', 'label' => 'Faktur', 'type' => 'text'],
                    ['key' => 'amount', 'label' => 'Jumlah', 'type' => 'money'],
                    ['key' => 'method', 'label' => 'Metode', 'type' => 'text'],
                    ['key' => 'paid_at', 'label' => 'Dibayar', 'type' => 'datetime'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                ],
                'sections' => [[
                    'title' => 'Pembayaran', 'fields' => [
                        ['name' => 'invoice_id', 'label' => 'Faktur', 'type' => 'select', 'rules' => 'required|exists:invoices,id', 'options' => fn () => Models\Invoice::orderByDesc('id')->limit(500)->pluck('number', 'id')],
                        ['name' => 'amount', 'label' => 'Jumlah', 'type' => 'number', 'rules' => 'required|numeric|min:0'],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'required|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'method', 'label' => 'Metode', 'type' => 'text', 'rules' => 'required|string|max:60'],
                        ['name' => 'transaction_id', 'label' => 'ID transaksi', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                        ['name' => 'paid_at', 'label' => 'Waktu bayar', 'type' => 'datetime', 'rules' => 'required|date'],
                        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|in:completed,pending,failed,refunded', 'options' => ['completed' => 'Selesai', 'pending' => 'Tertunda', 'failed' => 'Gagal', 'refunded' => 'Dikembalikan'], 'default' => 'completed'],
                        ['name' => 'note', 'label' => 'Catatan', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ],
                ]],
                'sample' => fn () => ['invoice_id' => Models\Invoice::factory()->create()->id, 'amount' => 100000, 'currency_id' => Models\Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'])->id, 'method' => 'transfer', 'paid_at' => now()->toDateTimeString(), 'status' => 'completed'],
            ],
            'credit_notes' => [
                'model' => CreditNote::class,
                'title' => 'Nota Kredit', 'pretitle' => 'Penjualan', 'icon' => 'receipt', 'group' => 'Penjualan',
                'search' => ['number'], 'sorts' => ['issue_date', 'total', 'created_at'],
                'filters' => ['status' => ['label' => 'Status', 'options' => ['Terbuka' => 'open', 'Dipakai' => 'applied', 'Dikembalikan' => 'refunded', 'Batal' => 'void']]],
                'with' => ['client', 'currency'], 'counts' => [],
                'columns' => [
                    ['key' => 'number', 'label' => 'Nomor', 'type' => 'text'],
                    ['key' => 'client.company_name', 'label' => 'Klien', 'type' => 'text'],
                    ['key' => 'issue_date', 'label' => 'Tanggal', 'type' => 'date'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'money'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                ],
                'sections' => [[
                    'title' => 'Nota kredit', 'fields' => [
                        ['name' => 'number', 'label' => 'Nomor', 'type' => 'text', 'rules' => 'required|string|max:40'],
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'required|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->pluck('company_name', 'id')],
                        ['name' => 'issue_date', 'label' => 'Tanggal terbit', 'type' => 'date', 'rules' => 'required|date'],
                        ['name' => 'total', 'label' => 'Total', 'type' => 'number', 'rules' => 'required|numeric|min:0'],
                        ['name' => 'applied_total', 'label' => 'Terpakai', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
                        ['name' => 'refunded_total', 'label' => 'Dikembalikan', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'default' => 0],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'required|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|in:open,applied,refunded,void', 'options' => ['open' => 'Terbuka', 'applied' => 'Dipakai', 'refunded' => 'Dikembalikan', 'void' => 'Batal'], 'default' => 'open'],
                        ['name' => 'reason', 'label' => 'Alasan', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ],
                ]],
                'sample' => fn () => ['number' => 'CN-'.uniqid(), 'client_id' => Models\Client::factory()->create()->id, 'issue_date' => now()->toDateString(), 'total' => 50000, 'applied_total' => 0, 'refunded_total' => 0, 'currency_id' => Models\Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'])->id, 'status' => 'open'],
            ],
            'expenses' => [
                'model' => Models\Expense::class,
                'title' => 'Beban', 'pretitle' => 'Keuangan', 'icon' => 'cash', 'group' => 'Finance',
                'search' => ['vendor', 'description'], 'sorts' => ['expense_date', 'amount', 'created_at'],
                'filters' => ['is_billable' => ['label' => 'Dapat ditagih', 'options' => ['Ya' => '1', 'Tidak' => '0']]],
                'with' => ['category', 'client', 'project', 'currency'], 'counts' => [],
                'columns' => [
                    ['key' => 'category.name', 'label' => 'Kategori', 'type' => 'text'],
                    ['key' => 'vendor', 'label' => 'Vendor', 'type' => 'text'],
                    ['key' => 'amount', 'label' => 'Jumlah', 'type' => 'money'],
                    ['key' => 'expense_date', 'label' => 'Tanggal', 'type' => 'date'],
                    ['key' => 'is_billable', 'label' => 'Billable', 'type' => 'bool'],
                    ['key' => 'is_invoiced', 'label' => 'Ditagih', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Beban', 'fields' => [
                        ['name' => 'expense_category_id', 'label' => 'Kategori', 'type' => 'select', 'rules' => 'nullable|exists:expense_categories,id', 'options' => fn () => Models\ExpenseCategory::orderBy('name')->pluck('name', 'id')],
                        ['name' => 'vendor', 'label' => 'Vendor', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'required|string'],
                        ['name' => 'amount', 'label' => 'Jumlah', 'type' => 'number', 'rules' => 'required|numeric|min:0'],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'required|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'tax_rate_id', 'label' => 'Pajak', 'type' => 'select', 'rules' => 'nullable|exists:tax_rates,id', 'options' => fn () => Models\TaxRate::orderBy('name')->pluck('name', 'id')],
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'nullable|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->limit(500)->pluck('company_name', 'id')],
                        ['name' => 'project_id', 'label' => 'Proyek', 'type' => 'select', 'rules' => 'nullable|exists:projects,id', 'options' => fn () => Models\Project::orderBy('name')->limit(500)->pluck('name', 'id')],
                        ['name' => 'expense_date', 'label' => 'Tanggal', 'type' => 'date', 'rules' => 'required|date'],
                        ['name' => 'is_billable', 'label' => 'Dapat ditagih', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'is_invoiced', 'label' => 'Sudah ditagih', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['description' => 'Beban '.uniqid(), 'amount' => 75000, 'currency_id' => Models\Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'])->id, 'expense_date' => now()->toDateString()],
            ],
            'projects' => [
                'model' => Models\Project::class,
                'title' => 'Proyek', 'pretitle' => 'Proyek', 'icon' => 'briefcase', 'group' => 'Proyek',
                'search' => ['name', 'client.company_name'], 'sorts' => ['deadline', 'created_at'],
                'filters' => ['status' => ['label' => 'Status', 'options' => ['Belum mulai' => 'not_started', 'Berjalan' => 'in_progress', 'Tahan' => 'on_hold', 'Selesai' => 'completed', 'Batal' => 'cancelled']]],
                'with' => ['client', 'projectManager', 'currency'], 'counts' => ['tasks', 'milestones'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'client.company_name', 'label' => 'Klien', 'type' => 'text'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ['key' => 'progress_pct', 'label' => 'Progress', 'type' => 'progress'],
                    ['key' => 'deadline', 'label' => 'Tenggat', 'type' => 'date'],
                ],
                'sections' => [[
                    'title' => 'Proyek', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'required|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->pluck('company_name', 'id')],
                        ['name' => 'project_manager_id', 'label' => 'Manajer proyek', 'type' => 'select', 'rules' => 'nullable|exists:users,id', 'options' => fn () => Models\User::where('is_active', true)->orderBy('name')->pluck('name', 'id')],
                        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|in:not_started,in_progress,on_hold,completed,cancelled', 'options' => ['not_started' => 'Belum mulai', 'in_progress' => 'Berjalan', 'on_hold' => 'Tahan', 'completed' => 'Selesai', 'cancelled' => 'Batal'], 'default' => 'not_started'],
                        ['name' => 'progress_pct', 'label' => 'Progress (%)', 'type' => 'number', 'rules' => 'nullable|numeric|min:0|max:100', 'default' => 0],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'start_date', 'label' => 'Tanggal mulai', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'deadline', 'label' => 'Tenggat', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'estimate_hours', 'label' => 'Estimasi jam', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'billing_method', 'label' => 'Metode tagih', 'type' => 'select', 'rules' => 'required|in:fixed,hourly,milestone,non_billable', 'options' => ['fixed' => 'Harga tetap', 'hourly' => 'Per jam', 'milestone' => 'Per milestone', 'non_billable' => 'Non-tagih'], 'default' => 'fixed'],
                        ['name' => 'fixed_price', 'label' => 'Harga tetap', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'hourly_rate', 'label' => 'Tarif per jam', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'currency_id', 'label' => 'Mata uang', 'type' => 'select', 'rules' => 'required|exists:currencies,id', 'options' => fn () => Models\Currency::orderBy('code')->pluck('code', 'id')],
                        ['name' => 'is_visible_to_customer', 'label' => 'Terlihat klien', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Proyek '.uniqid(), 'client_id' => Models\Client::factory()->create()->id, 'status' => 'not_started', 'billing_method' => 'fixed', 'currency_id' => Models\Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.'])->id],
            ],
            'milestones' => [
                'model' => Models\Milestone::class,
                'title' => 'Milestone', 'pretitle' => 'Proyek', 'icon' => 'flag', 'group' => 'Proyek',
                'search' => ['name', 'project.name'], 'sorts' => ['due_date', 'order', 'created_at'],
                'with' => ['project'], 'counts' => [],
                'columns' => [
                    ['key' => 'project.name', 'label' => 'Proyek', 'type' => 'text'],
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'due_date', 'label' => 'Tenggat', 'type' => 'date'],
                    ['key' => 'complete_pct', 'label' => 'Selesai', 'type' => 'progress'],
                    ['key' => 'order', 'label' => 'Urut', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Milestone', 'fields' => [
                        ['name' => 'project_id', 'label' => 'Proyek', 'type' => 'select', 'rules' => 'required|exists:projects,id', 'options' => fn () => Models\Project::orderBy('name')->limit(500)->pluck('name', 'id')],
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'due_date', 'label' => 'Tenggat', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'required|numeric', 'default' => 0],
                        ['name' => 'complete_pct', 'label' => 'Persen selesai', 'type' => 'number', 'rules' => 'required|numeric|min:0|max:100', 'default' => 0],
                    ],
                ]],
                'sample' => fn () => ['project_id' => Models\Project::factory()->create()->id, 'name' => 'Milestone '.uniqid(), 'order' => 0, 'complete_pct' => 0],
            ],
            'tasks' => [
                'model' => Models\Task::class,
                'title' => 'Tugas', 'pretitle' => 'Proyek', 'icon' => 'clipboard-list', 'group' => 'Proyek',
                'search' => ['title', 'project.name'], 'sorts' => ['due_date', 'created_at'],
                'filters' => ['status' => ['label' => 'Status', 'options' => ['Todo' => 'todo', 'Berjalan' => 'in_progress', 'Review' => 'in_review', 'Selesai' => 'done', 'Batal' => 'cancelled']], 'priority' => ['label' => 'Prioritas', 'options' => ['Rendah' => 'low', 'Sedang' => 'medium', 'Tinggi' => 'high', 'Mendesak' => 'urgent']]],
                'with' => ['project', 'milestone'], 'counts' => [],
                'columns' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'project.name', 'label' => 'Proyek', 'type' => 'text'],
                    ['key' => 'priority', 'label' => 'Prioritas', 'type' => 'badge'],
                    ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
                    ['key' => 'due_date', 'label' => 'Tenggat', 'type' => 'date'],
                ],
                'sections' => [[
                    'title' => 'Tugas', 'fields' => [
                        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'project_id', 'label' => 'Proyek', 'type' => 'select', 'rules' => 'nullable|exists:projects,id', 'options' => fn () => Models\Project::orderBy('name')->limit(500)->pluck('name', 'id')],
                        ['name' => 'milestone_id', 'label' => 'Milestone', 'type' => 'select', 'rules' => 'nullable|exists:milestones,id', 'options' => fn () => Models\Milestone::orderBy('name')->limit(500)->pluck('name', 'id')],
                        ['name' => 'parent_task_id', 'label' => 'Tugas induk', 'type' => 'select', 'rules' => 'nullable|exists:tasks,id', 'options' => fn () => Models\Task::whereNotIn('status', ['done', 'cancelled'])->orderBy('title')->limit(500)->pluck('title', 'id')],
                        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|in:todo,in_progress,in_review,done,cancelled', 'options' => ['todo' => 'Todo', 'in_progress' => 'Berjalan', 'in_review' => 'Review', 'done' => 'Selesai', 'cancelled' => 'Batal'], 'default' => 'todo'],
                        ['name' => 'priority', 'label' => 'Prioritas', 'type' => 'select', 'rules' => 'required|in:low,medium,high,urgent', 'options' => ['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi', 'urgent' => 'Mendesak'], 'default' => 'medium'],
                        ['name' => 'start_date', 'label' => 'Mulai', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'due_date', 'label' => 'Tenggat', 'type' => 'date', 'rules' => 'nullable|date'],
                        ['name' => 'estimate_hours', 'label' => 'Estimasi jam', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'hourly_rate', 'label' => 'Tarif per jam', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'is_billable', 'label' => 'Dapat ditagih', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'is_visible_to_customer', 'label' => 'Terlihat klien', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'assignees', 'label' => 'Pelaksana', 'type' => 'multiselect', 'rules' => 'nullable|array', 'options' => fn () => Models\User::where('is_active', true)->orderBy('name')->pluck('name', 'id'), 'sync' => 'assignees'],
                    ],
                ]],
                'sample' => fn () => ['title' => 'Tugas '.uniqid(), 'status' => 'todo', 'priority' => 'medium'],
            ],
            'time_entries' => [
                'model' => Models\TimeEntry::class,
                'title' => 'Catatan Waktu', 'pretitle' => 'Proyek', 'icon' => 'clock', 'group' => 'Proyek',
                'search' => ['note', 'task.title', 'project.name'], 'sorts' => ['start_at', 'created_at'],
                'filters' => ['is_billable' => ['label' => 'Billable', 'options' => ['Ya' => '1', 'Tidak' => '0']]],
                'with' => ['task', 'project', 'user'], 'counts' => [],
                'columns' => [
                    ['key' => 'task.title', 'label' => 'Tugas', 'type' => 'text'],
                    ['key' => 'project.name', 'label' => 'Proyek', 'type' => 'text'],
                    ['key' => 'user.name', 'label' => 'Pengguna', 'type' => 'text'],
                    ['key' => 'start_at', 'label' => 'Mulai', 'type' => 'datetime'],
                    ['key' => 'minutes', 'label' => 'Menit', 'type' => 'text'],
                    ['key' => 'is_billable', 'label' => 'Billable', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Catatan waktu', 'fields' => [
                        ['name' => 'task_id', 'label' => 'Tugas', 'type' => 'select', 'rules' => 'nullable|exists:tasks,id', 'options' => fn () => Models\Task::orderByDesc('id')->limit(500)->pluck('title', 'id')],
                        ['name' => 'project_id', 'label' => 'Proyek', 'type' => 'select', 'rules' => 'nullable|exists:projects,id', 'options' => fn () => Models\Project::orderBy('name')->limit(500)->pluck('name', 'id')],
                        ['name' => 'user_id', 'label' => 'Pengguna', 'type' => 'select', 'rules' => 'required|exists:users,id', 'options' => fn () => Models\User::where('is_active', true)->orderBy('name')->pluck('name', 'id')],
                        ['name' => 'start_at', 'label' => 'Mulai', 'type' => 'datetime', 'rules' => 'required|date'],
                        ['name' => 'end_at', 'label' => 'Selesai', 'type' => 'datetime', 'rules' => 'nullable|date|after_or_equal:start_at'],
                        ['name' => 'minutes', 'label' => 'Menit', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'hourly_rate', 'label' => 'Tarif per jam', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'is_billable', 'label' => 'Dapat ditagih', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'is_invoiced', 'label' => 'Sudah ditagih', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'note', 'label' => 'Catatan', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ],
                ]],
                'sample' => fn () => ['user_id' => Models\User::factory()->create()->id, 'start_at' => now()->subHour()->toDateTimeString(), 'minutes' => 60],
            ],
            'discussions' => [
                'model' => Models\Discussion::class,
                'title' => 'Diskusi', 'pretitle' => 'Proyek', 'icon' => 'message-circle', 'group' => 'Proyek',
                'search' => ['subject', 'project.name'], 'sorts' => ['created_at'],
                'with' => ['project', 'user'], 'counts' => [],
                'detail' => ['view' => 'tabler.crud.discussions_show', 'with' => ['project', 'user', 'replies.user']],
                'columns' => [
                    ['key' => 'project.name', 'label' => 'Proyek', 'type' => 'text'],
                    ['key' => 'subject', 'label' => 'Subjek', 'type' => 'text'],
                    ['key' => 'user.name', 'label' => 'Oleh', 'type' => 'text'],
                    ['key' => 'is_visible_to_customer', 'label' => 'Terlihat klien', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Diskusi', 'fields' => [
                        ['name' => 'project_id', 'label' => 'Proyek', 'type' => 'select', 'rules' => 'required|exists:projects,id', 'options' => fn () => Models\Project::orderBy('name')->limit(500)->pluck('name', 'id')],
                        ['name' => 'subject', 'label' => 'Subjek', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'body', 'label' => 'Isi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'is_visible_to_customer', 'label' => 'Terlihat klien', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'auto_user' => ['user_id'],
                'sample' => fn () => ['project_id' => Models\Project::factory()->create()->id, 'subject' => 'Diskusi '.uniqid()],
            ],
            'tickets' => [
                'model' => Models\Ticket::class,
                'title' => 'Tiket', 'pretitle' => 'Dukungan', 'icon' => 'ticket', 'group' => 'Support',
                'search' => ['number', 'subject', 'client.company_name'], 'sorts' => ['created_at'],
                'filters' => ['status_id' => ['label' => 'Status', 'options' => fn () => Models\TicketStatus::orderBy('order')->pluck('name', 'id')], 'priority_id' => ['label' => 'Prioritas', 'options' => fn () => Models\TicketPriority::orderBy('order')->pluck('name', 'id')]],
                'with' => ['client', 'department', 'priority', 'status', 'assignee'], 'counts' => [],
                'detail' => ['view' => 'tabler.crud.tickets_show', 'with' => ['client', 'department', 'priority', 'status', 'assignee', 'replies.user']],
                'columns' => [
                    ['key' => 'number', 'label' => 'Nomor', 'type' => 'text'],
                    ['key' => 'subject', 'label' => 'Subjek', 'type' => 'text'],
                    ['key' => 'client.company_name', 'label' => 'Klien', 'type' => 'text'],
                    ['key' => 'priority.name', 'label' => 'Prioritas', 'type' => 'badge'],
                    ['key' => 'status.name', 'label' => 'Status', 'type' => 'badge'],
                    ['key' => 'assignee.name', 'label' => 'Petugas', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Tiket', 'fields' => [
                        ['name' => 'number', 'label' => 'Nomor', 'type' => 'text', 'rules' => 'required|string|max:40|unique:tickets,number,{id}'],
                        ['name' => 'client_id', 'label' => 'Klien', 'type' => 'select', 'rules' => 'nullable|exists:clients,id', 'options' => fn () => Models\Client::orderBy('company_name')->limit(500)->pluck('company_name', 'id')],
                        ['name' => 'contact_id', 'label' => 'Kontak', 'type' => 'select', 'rules' => 'nullable|exists:contacts,id', 'options' => fn () => Models\Contact::orderBy('first_name')->limit(500)->pluck('first_name', 'id')],
                        ['name' => 'subject', 'label' => 'Subjek', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'body', 'label' => 'Isi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'department_id', 'label' => 'Departemen', 'type' => 'select', 'rules' => 'required|exists:departments,id', 'options' => fn () => Models\Department::where('is_active', true)->pluck('name', 'id')],
                        ['name' => 'priority_id', 'label' => 'Prioritas', 'type' => 'select', 'rules' => 'required|exists:ticket_priorities,id', 'options' => fn () => Models\TicketPriority::where('is_active', true)->orderBy('order')->pluck('name', 'id')],
                        ['name' => 'status_id', 'label' => 'Status', 'type' => 'select', 'rules' => 'required|exists:ticket_statuses,id', 'options' => fn () => Models\TicketStatus::orderBy('order')->pluck('name', 'id')],
                        ['name' => 'assigned_to', 'label' => 'Petugas', 'type' => 'select', 'rules' => 'nullable|exists:users,id', 'options' => fn () => Models\User::where('is_active', true)->orderBy('name')->pluck('name', 'id')],
                        ['name' => 'related_project_id', 'label' => 'Proyek terkait', 'type' => 'select', 'rules' => 'nullable|exists:projects,id', 'options' => fn () => Models\Project::orderBy('name')->limit(500)->pluck('name', 'id')],
                    ],
                ]],
                'sample' => fn () => ['number' => 'TCK-'.uniqid(), 'subject' => 'Tiket '.uniqid(), 'department_id' => Models\Department::firstOrCreate(['name' => 'Umum'])->id, 'priority_id' => Models\TicketPriority::firstOrCreate(['name' => 'Sedang'], ['color' => '#6b7280', 'order' => 0])->id, 'status_id' => Models\TicketStatus::firstOrCreate(['name' => 'Terbuka'], ['color' => '#3b82f6', 'order' => 0])->id],
            ],
            'kb_categories' => [
                'model' => Models\KbCategory::class,
                'title' => 'Kategori KB', 'pretitle' => 'Dukungan', 'icon' => 'folder', 'group' => 'Support',
                'search' => ['name', 'slug'], 'sorts' => ['order', 'name'],
                'with' => ['parent'], 'counts' => [],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'sub' => 'slug'],
                    ['key' => 'parent.name', 'label' => 'Induk', 'type' => 'text'],
                    ['key' => 'order', 'label' => 'Urut', 'type' => 'text'],
                    ['key' => 'is_public', 'label' => 'Publik', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Kategori basis pengetahuan', 'fields' => [
                        ['name' => 'parent_id', 'label' => 'Induk', 'type' => 'select', 'rules' => 'nullable|exists:kb_categories,id', 'options' => fn () => Models\KbCategory::orderBy('name')->pluck('name', 'id')],
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:180'],
                        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'required|string|max:180|unique:kb_categories,slug,{id}'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'required|numeric', 'default' => 0],
                        ['name' => 'is_public', 'label' => 'Publik', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Kategori '.uniqid(), 'slug' => 'kat-'.uniqid(), 'order' => 0],
            ],
            'kb_articles' => [
                'model' => Models\KbArticle::class,
                'title' => 'Artikel KB', 'pretitle' => 'Dukungan', 'icon' => 'book', 'group' => 'Support',
                'search' => ['title', 'slug', 'category.name'], 'sorts' => ['published_at', 'created_at', 'view_count'],
                'filters' => ['is_published' => ['label' => 'Terbit', 'options' => ['Ya' => '1', 'Tidak' => '0']]],
                'with' => ['category', 'author'], 'counts' => [],
                'columns' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'sub' => 'slug'],
                    ['key' => 'category.name', 'label' => 'Kategori', 'type' => 'text'],
                    ['key' => 'is_published', 'label' => 'Terbit', 'type' => 'bool'],
                    ['key' => 'view_count', 'label' => 'Dilihat', 'type' => 'text'],
                    ['key' => 'published_at', 'label' => 'Terbit pada', 'type' => 'datetime'],
                ],
                'sections' => [[
                    'title' => 'Artikel', 'fields' => [
                        ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'rules' => 'required|exists:kb_categories,id', 'options' => fn () => Models\KbCategory::orderBy('name')->pluck('name', 'id')],
                        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'required|string|max:255|unique:kb_articles,slug,{id}'],
                        ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'content', 'label' => 'Isi', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 10],
                        ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'published_at', 'label' => 'Waktu terbit', 'type' => 'datetime', 'rules' => 'nullable|date'],
                        ['name' => 'meta_title', 'label' => 'Meta title', 'type' => 'text', 'rules' => 'nullable|string|max:70'],
                        ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rules' => 'nullable|string|max:500'],
                    ],
                ]],
                'auto_user' => ['author_id'],
                'sample' => fn () => ['category_id' => Models\KbCategory::firstOrCreate(['name' => 'Umum', 'slug' => 'umum'], ['order' => 0])->id, 'title' => 'Artikel '.uniqid(), 'slug' => 'art-'.uniqid(), 'content' => 'Isi artikel'],
            ],
            'announcements' => [
                'model' => Models\Announcement::class,
                'title' => 'Pengumuman', 'pretitle' => 'Pemasaran', 'icon' => 'speakerphone', 'group' => 'Marketing',
                'search' => ['title'], 'sorts' => ['publish_at', 'created_at'],
                'filters' => ['audience' => ['label' => 'Audiens', 'options' => ['Admin' => 'admin', 'Portal' => 'portal', 'Keduanya' => 'both']]],
                'columns' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'audience', 'label' => 'Audiens', 'type' => 'badge'],
                    ['key' => 'publish_at', 'label' => 'Terbit', 'type' => 'datetime'],
                    ['key' => 'expires_at', 'label' => 'Kedaluwarsa', 'type' => 'datetime'],
                ],
                'sections' => [[
                    'title' => 'Pengumuman', 'fields' => [
                        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:180'],
                        ['name' => 'body', 'label' => 'Isi', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 4],
                        ['name' => 'audience', 'label' => 'Audiens', 'type' => 'select', 'rules' => 'required|in:admin,portal,both', 'options' => ['admin' => 'Panel admin', 'portal' => 'Portal klien', 'both' => 'Keduanya'], 'default' => 'admin'],
                        ['name' => 'publish_at', 'label' => 'Terbit pada', 'type' => 'datetime', 'rules' => 'required|date'],
                        ['name' => 'expires_at', 'label' => 'Kedaluwarsa', 'type' => 'datetime', 'rules' => 'nullable|date|after_or_equal:publish_at'],
                    ],
                ]],
                'auto_user' => ['author_id'],
                'sample' => fn () => ['title' => 'Pengumuman '.uniqid(), 'body' => 'Isi pengumuman', 'audience' => 'admin', 'publish_at' => now()->toDateTimeString()],
            ],
            'newsletter_subscribers' => [
                'model' => Models\NewsletterSubscriber::class,
                'title' => 'Pelanggan Buletin', 'pretitle' => 'Pemasaran', 'icon' => 'mail', 'group' => 'Marketing',
                'search' => ['email', 'name'], 'sorts' => ['created_at'],
                'filters' => ['is_active' => ['label' => 'Aktif', 'options' => ['Ya' => '1', 'Tidak' => '0']]],
                'columns' => [
                    ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'source', 'label' => 'Sumber', 'type' => 'badge'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                    ['key' => 'confirmed_at', 'label' => 'Dikonfirmasi', 'type' => 'datetime'],
                ],
                'sections' => [[
                    'title' => 'Pelanggan', 'fields' => [
                        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'required|email|max:255|unique:newsletter_subscribers,email,{id}'],
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'nullable|string|max:180'],
                        ['name' => 'source', 'label' => 'Sumber', 'type' => 'text', 'rules' => 'nullable|string|max:60'],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'sample' => fn () => ['email' => 'nl'.uniqid().'@x.id', 'name' => 'Pelanggan'],
            ],
            'surveys' => [
                'model' => Models\Survey::class,
                'title' => 'Survei', 'pretitle' => 'Pemasaran', 'icon' => 'clipboard-list', 'group' => 'Marketing',
                'search' => ['title'], 'sorts' => ['created_at'],
                'with' => [], 'counts' => ['responses'],
                'columns' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'responses_count', 'label' => 'Respons', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                    ['key' => 'created_at', 'label' => 'Dibuat', 'type' => 'datetime'],
                ],
                'sections' => [[
                    'title' => 'Survei', 'fields' => [
                        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:180'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'audience', 'label' => 'Audiens', 'type' => 'select', 'rules' => 'required|in:internal,external,all', 'options' => ['internal' => 'Internal', 'external' => 'Eksternal', 'all' => 'Semua'], 'default' => 'internal'],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'auto_user' => ['created_by'],
                'sample' => fn () => ['title' => 'Survei '.uniqid(), 'audience' => 'internal'],
            ],
            'survey_questions' => [
                'model' => Models\SurveyQuestion::class,
                'title' => 'Pertanyaan Survei', 'pretitle' => 'Pemasaran', 'icon' => 'help', 'group' => 'Marketing',
                'search' => ['question'], 'sorts' => ['order', 'id'],
                'filters' => ['survey_id' => ['label' => 'Survei', 'options' => fn () => Models\Survey::orderByDesc('id')->limit(200)->pluck('title', 'id')], 'type' => ['label' => 'Tipe', 'options' => ['Rating' => 'rating', 'NPS' => 'nps', 'Pilihan tunggal' => 'single_choice', 'Dropdown' => 'select', 'Pilihan ganda' => 'multiple_choice', 'Teks singkat' => 'text', 'Teks panjang' => 'textarea']]],
                'with' => ['survey'], 'counts' => [],
                'columns' => [
                    ['key' => 'survey.title', 'label' => 'Survei', 'type' => 'text'],
                    ['key' => 'question', 'label' => 'Pertanyaan', 'type' => 'text'],
                    ['key' => 'type', 'label' => 'Tipe', 'type' => 'badge'],
                    ['key' => 'order', 'label' => 'Urut', 'type' => 'text'],
                    ['key' => 'is_required', 'label' => 'Wajib', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Pertanyaan', 'fields' => [
                        ['name' => 'survey_id', 'label' => 'Survei', 'type' => 'select', 'rules' => 'required|exists:surveys,id', 'options' => fn () => Models\Survey::orderByDesc('id')->limit(200)->pluck('title', 'id')],
                        ['name' => 'question', 'label' => 'Pertanyaan', 'type' => 'text', 'rules' => 'required|string|max:500'],
                        ['name' => 'type', 'label' => 'Tipe jawaban', 'type' => 'select', 'rules' => 'required|in:rating,nps,single_choice,select,multiple_choice,text,textarea', 'options' => ['rating' => 'Rating (1–5)', 'nps' => 'NPS (0–10)', 'single_choice' => 'Pilihan tunggal', 'select' => 'Dropdown', 'multiple_choice' => 'Pilihan ganda', 'text' => 'Teks singkat', 'textarea' => 'Teks panjang']],
                        ['name' => 'options', 'label' => 'Opsi (JSON, mis. ["Ya","Tidak"])', 'type' => 'textarea', 'rules' => 'nullable|json', 'json' => true, 'rows' => 3, 'help' => 'Hanya untuk tipe pilihan/dropdown. Kosongkan untuk lainnya.'],
                        ['name' => 'is_required', 'label' => 'Wajib diisi', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'order', 'label' => 'Urutan', 'type' => 'number', 'rules' => 'required|numeric', 'default' => 0],
                    ],
                ]],
                'sample' => fn () => ['survey_id' => Models\Survey::firstOrCreate(['title' => 'Survei Umum'], ['audience' => 'internal'])->id, 'question' => 'Puas? '.uniqid(), 'type' => 'rating', 'order' => 0],
            ],
            'survey_responses' => [
                'model' => Models\SurveyResponse::class,
                'title' => 'Jawaban Survei', 'pretitle' => 'Pemasaran', 'icon' => 'clipboard-check', 'group' => 'Marketing',
                'readonly' => true, 'roles' => ['owner', 'admin', 'support'],
                'search' => ['anonymous_token', 'survey.title'], 'sorts' => ['submitted_at', 'created_at'],
                'filters' => ['survey_id' => ['label' => 'Survei', 'options' => fn () => Models\Survey::orderByDesc('id')->limit(200)->pluck('title', 'id')]],
                'with' => ['survey', 'contact'], 'counts' => ['answers'],
                'columns' => [
                    ['key' => 'survey.title', 'label' => 'Survei', 'type' => 'text'],
                    ['key' => 'contact.email', 'label' => 'Responden', 'type' => 'text'],
                    ['key' => 'answers_count', 'label' => 'Jawaban', 'type' => 'text'],
                    ['key' => 'submitted_at', 'label' => 'Dikirim', 'type' => 'datetime'],
                    ['key' => 'ip_address', 'label' => 'IP', 'type' => 'text'],
                ],
                'detail' => ['view' => 'tabler.crud.survey_responses_show', 'with' => ['survey', 'contact', 'answers.question']],
                'sections' => [],
                'sample' => fn () => [],
            ],
            'blog_categories' => [
                'model' => Models\BlogCategory::class,
                'title' => 'Kategori Blog', 'pretitle' => 'Pemasaran', 'icon' => 'folder', 'group' => 'Marketing',
                'search' => ['name', 'slug'], 'sorts' => ['name', 'created_at'],
                'counts' => ['posts'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'sub' => 'slug'],
                    ['key' => 'posts_count', 'label' => 'Artikel', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Kategori blog', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:180'],
                        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'required|string|max:180|unique:blog_categories,slug,{id}'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                    ],
                ]],
                'sample' => fn () => ['name' => 'Kategori '.uniqid(), 'slug' => 'bcat-'.uniqid()],
            ],
            'blog_posts' => [
                'model' => Models\BlogPost::class,
                'title' => 'Artikel Blog', 'pretitle' => 'Pemasaran', 'icon' => 'newspaper', 'group' => 'Marketing',
                'search' => ['title', 'slug'], 'sorts' => ['published_at', 'created_at'],
                'filters' => ['is_published' => ['label' => 'Terbit', 'options' => ['Ya' => '1', 'Tidak' => '0']]],
                'with' => ['category', 'author'], 'counts' => [],
                'columns' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'sub' => 'slug'],
                    ['key' => 'category.name', 'label' => 'Kategori', 'type' => 'text'],
                    ['key' => 'author.name', 'label' => 'Penulis', 'type' => 'text'],
                    ['key' => 'is_published', 'label' => 'Terbit', 'type' => 'bool'],
                    ['key' => 'published_at', 'label' => 'Terbit pada', 'type' => 'datetime'],
                ],
                'sections' => [[
                    'title' => 'Artikel blog', 'fields' => [
                        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => 'required|string|max:255|unique:blog_posts,slug,{id}'],
                        ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'rules' => 'nullable|exists:blog_categories,id', 'options' => fn () => Models\BlogCategory::orderBy('name')->pluck('name', 'id')],
                        ['name' => 'content', 'label' => 'Isi', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 12],
                        ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'featured_image', 'label' => 'Gambar utama', 'type' => 'file', 'rules' => 'nullable|image|max:2048', 'dir' => 'blog/images'],
                        ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'published_at', 'label' => 'Waktu terbit', 'type' => 'datetime', 'rules' => 'nullable|date'],
                        ['name' => 'meta_title', 'label' => 'Meta title', 'type' => 'text', 'rules' => 'nullable|string|max:70'],
                        ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rules' => 'nullable|string|max:160'],
                    ],
                ]],
                'auto_user' => ['author_id'],
                'sample' => fn () => ['title' => 'Blog '.uniqid(), 'slug' => 'blog-'.uniqid(), 'content' => 'Isi artikel blog'],
            ],
            'providers' => [
                'model' => Models\Provider::class,
                'title' => 'Provider Integrasi', 'pretitle' => 'Integrasi', 'icon' => 'cloud', 'group' => 'Integrasi',
                'roles' => ['owner', 'admin'],
                'search' => ['name', 'base_url'], 'sorts' => ['priority', 'created_at'],
                'filters' => ['type' => ['label' => 'Tipe', 'options' => ['Pembayaran' => 'payment', 'Email' => 'mail', 'SMS' => 'sms', 'Penyimpanan' => 'storage', 'LLM' => 'llm', 'Kurs' => 'currency_rate']], 'is_active' => ['label' => 'Aktif', 'options' => ['Ya' => '1', 'Tidak' => '0']]],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'type', 'label' => 'Tipe', 'type' => 'badge'],
                    ['key' => 'api_format', 'label' => 'Format', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                    ['key' => 'priority', 'label' => 'Prioritas', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Provider', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:120'],
                        ['name' => 'type', 'label' => 'Tipe', 'type' => 'select', 'rules' => 'required|in:payment,mail,mail_inbound,sms,storage,llm,currency_rate', 'options' => ['payment' => 'Pembayaran', 'mail' => 'Email', 'mail_inbound' => 'Email masuk', 'sms' => 'SMS', 'storage' => 'Penyimpanan', 'llm' => 'LLM / AI', 'currency_rate' => 'Kurs']],
                        ['name' => 'api_format', 'label' => 'Format API', 'type' => 'text', 'rules' => 'required|string|max:60', 'help' => 'Contoh: redirect_flow, smtp, rest_api, s3_compatible, openai_compatible.'],
                        ['name' => 'base_url', 'label' => 'Base URL', 'type' => 'url', 'rules' => 'nullable|url|max:255'],
                        ['name' => 'api_key', 'label' => 'API key / secret (tidak pernah ditampilkan)', 'type' => 'password', 'rules' => 'nullable|string|max:2000', 'virtual' => true, 'keep_if_empty' => true],
                        ['name' => 'extra_headers', 'label' => 'Header tambahan (JSON)', 'type' => 'textarea', 'rules' => 'nullable|json', 'json' => true, 'rows' => 3],
                        ['name' => 'extra_config', 'label' => 'Konfigurasi tambahan (JSON)', 'type' => 'textarea', 'rules' => 'nullable|json', 'json' => true, 'rows' => 5],
                        ['name' => 'priority', 'label' => 'Prioritas', 'type' => 'number', 'rules' => 'required|numeric', 'default' => 0],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'auto_user' => ['created_by'],
                'sample' => fn () => ['name' => 'Provider '.uniqid(), 'type' => 'mail', 'api_format' => 'smtp', 'priority' => 0],
            ],
            'webhooks' => [
                'model' => Models\Webhook::class,
                'title' => 'Webhook', 'pretitle' => 'Integrasi', 'icon' => 'send', 'group' => 'Integrasi',
                'roles' => ['owner', 'admin'],
                'search' => ['url'], 'sorts' => ['created_at'],
                'filters' => ['event' => ['label' => 'Event', 'options' => ['invoice.paid' => 'invoice.paid', 'invoice.overdue' => 'invoice.overdue', 'lead.created' => 'lead.created', 'lead.converted' => 'lead.converted', 'ticket.opened' => 'ticket.opened', 'ticket.resolved' => 'ticket.resolved', 'estimate.accepted' => 'estimate.accepted', 'payment.received' => 'payment.received']], 'is_active' => ['label' => 'Aktif', 'options' => ['Ya' => '1', 'Tidak' => '0']]],
                'columns' => [
                    ['key' => 'event', 'label' => 'Event', 'type' => 'badge'],
                    ['key' => 'url', 'label' => 'URL', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                ],
                'sections' => [[
                    'title' => 'Webhook', 'fields' => [
                        ['name' => 'event', 'label' => 'Event', 'type' => 'select', 'rules' => 'required|in:invoice.paid,invoice.overdue,lead.created,lead.converted,ticket.opened,ticket.resolved,estimate.accepted,payment.received', 'options' => ['invoice.paid' => 'invoice.paid', 'invoice.overdue' => 'invoice.overdue', 'lead.created' => 'lead.created', 'lead.converted' => 'lead.converted', 'ticket.opened' => 'ticket.opened', 'ticket.resolved' => 'ticket.resolved', 'estimate.accepted' => 'estimate.accepted', 'payment.received' => 'payment.received']],
                        ['name' => 'url', 'label' => 'URL tujuan', 'type' => 'url', 'rules' => 'required|url|max:500'],
                        ['name' => 'secret', 'label' => 'Secret HMAC (tidak pernah ditampilkan)', 'type' => 'password', 'rules' => 'required|string|max:120', 'keep_if_empty' => true],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'auto_user' => ['created_by'],
                'sample' => fn () => ['event' => 'lead.created', 'url' => 'https://hook.x.id/'.uniqid(), 'secret' => 's3cret-'.uniqid()],
            ],
            'users' => [
                'model' => Models\User::class,
                'title' => 'Pengguna', 'pretitle' => 'Sistem', 'icon' => 'users', 'group' => 'Sistem',
                'search' => ['name', 'email', 'phone'], 'sorts' => ['name', 'created_at'],
                'filters' => ['is_active' => ['label' => 'Aktif', 'options' => ['Ya' => '1', 'Tidak' => '0']]],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'sub' => 'email'],
                    ['key' => 'job_title', 'label' => 'Jabatan', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'bool'],
                    ['key' => 'last_login_at', 'label' => 'Login terakhir', 'type' => 'datetime'],
                ],
                'sections' => [[
                    'title' => 'Pengguna', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'required|email|max:255|unique:users,email,{id}'],
                        ['name' => 'phone', 'label' => 'Telepon', 'type' => 'tel', 'rules' => 'nullable|string|max:40'],
                        ['name' => 'job_title', 'label' => 'Jabatan', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                        ['name' => 'hourly_rate', 'label' => 'Tarif per jam', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                        ['name' => 'locale', 'label' => 'Bahasa', 'type' => 'select', 'rules' => 'required|in:id,en', 'options' => ['id' => 'Indonesia', 'en' => 'English'], 'default' => 'id'],
                        ['name' => 'timezone', 'label' => 'Zona waktu', 'type' => 'text', 'rules' => 'required|string|max:60', 'default' => 'Asia/Jakarta'],
                        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'password', 'label' => 'Password (kosongkan bila tak diubah)', 'type' => 'password', 'rules' => 'nullable|string|min:8'],
                    ],
                ]],
                'hash' => ['password'],
                'sample' => fn () => ['name' => 'User '.uniqid(), 'email' => 'user'.uniqid().'@x.id', 'locale' => 'id', 'timezone' => 'Asia/Jakarta', 'password' => 'password123'],
            ],
            'calendar_events' => [
                'model' => Models\CalendarEvent::class,
                'title' => 'Agenda Kalender', 'pretitle' => 'Sistem', 'icon' => 'calendar', 'group' => 'Sistem',
                'search' => ['title'], 'sorts' => ['starts_at', 'created_at'],
                'with' => ['user'], 'counts' => [],
                'columns' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'starts_at', 'label' => 'Mulai', 'type' => 'datetime'],
                    ['key' => 'ends_at', 'label' => 'Selesai', 'type' => 'datetime'],
                    ['key' => 'all_day', 'label' => 'Seharian', 'type' => 'bool'],
                    ['key' => 'user.name', 'label' => 'Pemilik', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Agenda', 'fields' => [
                        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'starts_at', 'label' => 'Mulai', 'type' => 'datetime', 'rules' => 'required|date'],
                        ['name' => 'ends_at', 'label' => 'Selesai', 'type' => 'datetime', 'rules' => 'nullable|date|after_or_equal:starts_at'],
                        ['name' => 'all_day', 'label' => 'Seharian', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                        ['name' => 'color', 'label' => 'Warna', 'type' => 'color', 'rules' => 'nullable|string|max:20', 'default' => '#3b82f6'],
                        ['name' => 'reminder_minutes_before', 'label' => 'Ingatkan (menit sebelum)', 'type' => 'number', 'rules' => 'nullable|numeric|min:0'],
                    ],
                ]],
                'auto_user' => ['user_id'],
                'sample' => fn () => ['title' => 'Agenda '.uniqid(), 'starts_at' => now()->addDay()->toDateTimeString()],
            ],
            'goals' => [
                'model' => Models\Goal::class,
                'title' => 'Target', 'pretitle' => 'Sistem', 'icon' => 'target', 'group' => 'Sistem',
                'search' => ['name'], 'sorts' => ['end_date', 'created_at'],
                'filters' => ['metric' => ['label' => 'Metrik', 'options' => ['Pendapatan' => 'revenue', 'Invoice lunas' => 'invoices_paid_count', 'Tiket selesai' => 'tickets_resolved', 'Prospek konversi' => 'leads_converted']]],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'metric', 'label' => 'Metrik', 'type' => 'badge'],
                    ['key' => 'current', 'label' => 'Kini', 'type' => 'text'],
                    ['key' => 'target', 'label' => 'Target', 'type' => 'text'],
                    ['key' => 'end_date', 'label' => 'Berakhir', 'type' => 'date'],
                ],
                'sections' => [[
                    'title' => 'Target', 'fields' => [
                        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:180'],
                        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                        ['name' => 'metric', 'label' => 'Metrik', 'type' => 'select', 'rules' => 'required|in:revenue,invoices_paid_count,tickets_resolved,leads_converted', 'options' => ['revenue' => 'Pendapatan', 'invoices_paid_count' => 'Jumlah invoice lunas', 'tickets_resolved' => 'Tiket selesai', 'leads_converted' => 'Prospek konversi']],
                        ['name' => 'target', 'label' => 'Target', 'type' => 'number', 'rules' => 'required|numeric'],
                        ['name' => 'current', 'label' => 'Capaian kini', 'type' => 'number', 'rules' => 'nullable|numeric', 'default' => 0],
                        ['name' => 'start_date', 'label' => 'Tanggal mulai', 'type' => 'date', 'rules' => 'required|date'],
                        ['name' => 'end_date', 'label' => 'Tanggal berakhir', 'type' => 'date', 'rules' => 'required|date|after_or_equal:start_date'],
                    ],
                ]],
                'auto_user' => ['user_id'],
                'sample' => fn () => ['name' => 'Target '.uniqid(), 'metric' => 'revenue', 'target' => 1000000, 'start_date' => now()->toDateString(), 'end_date' => now()->addMonth()->toDateString()],
            ],
            'canned_responses' => [
                'model' => Models\CannedResponse::class,
                'title' => 'Jawaban Cepat', 'pretitle' => 'Dukungan', 'icon' => 'message', 'group' => 'Support',
                'search' => ['title', 'category'], 'sorts' => ['title', 'created_at'],
                'with' => ['department', 'creator'], 'counts' => [],
                'columns' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'sub' => 'category'],
                    ['key' => 'department.name', 'label' => 'Departemen', 'type' => 'text'],
                    ['key' => 'is_shared', 'label' => 'Dibagikan', 'type' => 'bool'],
                    ['key' => 'creator.name', 'label' => 'Pembuat', 'type' => 'text'],
                ],
                'sections' => [[
                    'title' => 'Jawaban cepat', 'fields' => [
                        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:200'],
                        ['name' => 'content', 'label' => 'Isi', 'type' => 'textarea', 'rules' => 'required|string', 'rows' => 8],
                        ['name' => 'category', 'label' => 'Kategori', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                        ['name' => 'department_id', 'label' => 'Departemen (kosong = semua)', 'type' => 'select', 'rules' => 'nullable|exists:departments,id', 'options' => fn () => Models\Department::where('is_active', true)->pluck('name', 'id')],
                        ['name' => 'is_shared', 'label' => 'Terlihat semua staf support', 'type' => 'switch', 'rules' => 'nullable|boolean'],
                    ],
                ]],
                'auto_user' => ['created_by'],
                'sample' => fn () => ['title' => 'Balasan '.uniqid(), 'content' => 'Isi balasan cepat'],
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return static::all()[$key] ?? null;
    }

    public static function keys(): array
    {
        return array_keys(static::all());
    }

    /** Kelompok navigasi: group => [resource keys]. */
    public static function nav(): array
    {
        $groups = [];
        foreach (static::all() as $key => $cfg) {
            $groups[$cfg['group']][] = $key;
        }

        return $groups;
    }

    public static function allowed(string $key): bool
    {
        $cfg = static::get($key);
        if (! $cfg || ! auth()->check()) {
            return false;
        }
        if (! empty($cfg['roles']) && ! auth()->user()->hasAnyRole($cfg['roles'])) {
            return false;
        }
        $policy = Gate::getPolicyFor($cfg['model']);
        if ($policy) {
            return Gate::allows('viewAny', $cfg['model']);
        }

        return true;
    }

    public static function url(string $key): string
    {
        $cfg = static::get($key);
        if (($cfg['custom'] ?? false) && $key === 'clients') {
            return route('t.clients.index');
        }

        return route('t.crud.index', $key);
    }

    /** Laporan: key => [title, icon, perm]. */
    public static function reports(): array
    {
        return [
            'sales' => ['title' => 'Laporan penjualan', 'icon' => 'chart-bar', 'perm' => 'view.report.sales'],
            'aging' => ['title' => 'Umur piutang', 'icon' => 'clock', 'perm' => 'view.report.sales'],
            'leads' => ['title' => 'Laporan prospek', 'icon' => 'sparkles', 'perm' => 'view.report.leads'],
            'time' => ['title' => 'Laporan waktu', 'icon' => 'clock', 'perm' => 'view.report.time'],
            'tickets' => ['label' => 'Laporan tiket', 'title' => 'Laporan tiket', 'icon' => 'ticket', 'perm' => 'view.report.tickets'],
            'profitability' => ['title' => 'Profitabilitas proyek', 'icon' => 'trending-up', 'perm' => 'view.report.project_profitability'],
            'expenses' => ['title' => 'Laporan beban', 'icon' => 'cash', 'perm' => 'view.report.expenses'],
        ];
    }

    /** Halaman operasional khusus: [route, title, icon, group, gate callable]. */
    public static function extras(): array
    {
        return [
            ['route' => 't.kanban', 'title' => 'Kanban', 'icon' => 'layout-grid', 'group' => 'CRM', 'gate' => fn () => Gate::allows('viewAny', Models\Lead::class)],
            ['route' => 't.gantt', 'title' => 'Gantt', 'icon' => 'chart-bar', 'group' => 'Proyek', 'gate' => fn () => Gate::allows('viewAny', Models\Project::class)],
            ['route' => 't.calendar', 'title' => 'Kalender', 'icon' => 'calendar', 'group' => 'Sistem', 'gate' => fn () => auth()->check()],
            ['route' => 't.audit', 'title' => 'Audit Log', 'icon' => 'shield-check', 'group' => 'Sistem', 'gate' => fn () => auth()->user()?->hasAnyRole(['owner', 'admin']) ?? false],
            ['route' => 't.deliveries', 'title' => 'Pengiriman Webhook', 'icon' => 'send', 'group' => 'Integrasi', 'gate' => fn () => auth()->user()?->hasAnyRole(['owner', 'admin']) ?? false],
            ['route' => 't.settings', 'title' => 'Pengaturan', 'icon' => 'settings', 'group' => 'Sistem', 'gate' => fn () => auth()->user()?->hasAnyRole(['owner', 'admin']) ?? false],
            ['route' => 't.ai', 'title' => 'Pengaturan AI', 'icon' => 'sparkles', 'group' => 'Integrasi', 'gate' => fn () => auth()->user()?->hasAnyRole(['owner', 'admin']) ?? false],
            ['route' => 't.webtolead', 'title' => 'Web-to-Lead', 'icon' => 'code', 'group' => 'CRM', 'gate' => fn () => Gate::allows('viewAny', Models\Lead::class)],
        ];
    }
}
