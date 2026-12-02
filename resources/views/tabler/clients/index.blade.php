@extends('tabler._layout', ['title' => 'Klien', 'pretitle' => 'Master Data'])

@section('actions')
    @can('create', App\Models\Client::class)
        <a href="{{ route('t.clients.create') }}" class="btn btn-primary d-none d-sm-inline-block">
            <x-ti name="plus" class="icon" /> Tambah klien
        </a>
        <a href="{{ route('t.clients.create') }}" class="btn btn-primary d-sm-none btn-icon" aria-label="Tambah klien">
            <x-ti name="plus" class="icon" />
        </a>
    @endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('t.clients.index') }}" class="row g-2 w-100" role="search">
            <div class="col-12 col-md-5">
                <div class="input-icon">
                    <span class="input-icon-addon"><x-ti name="search" class="icon" /></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, industri, telepon, NPWP…" aria-label="Cari klien">
                </div>
            </div>
            <div class="col-8 col-md-3">
                <select name="status" class="form-select" aria-label="Filter status" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-auto">
                <button type="submit" class="btn btn-outline-primary w-100">Cari</button>
            </div>
            @if (request('q') || request('status'))
                <div class="col-12 col-md-auto">
                    <a href="{{ route('t.clients.index') }}" class="btn btn-ghost-secondary w-100">Reset</a>
                </div>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    @php
                        $nextDir = fn ($col) => ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
                        $arrow = fn ($col) => $sort === $col ? ($dir === 'asc' ? '↑' : '↓') : '';
                        $link = fn ($col, $label) => '<a href="'.e(route('t.clients.index', array_merge(request()->query(), ['sort' => $col, 'dir' => $nextDir($col)]))).'" class="text-reset">'.e($label).' '.$arrow($col).'</a>';
                    @endphp
                    <th>{!! $link('company_name', 'Perusahaan') !!}</th>
                    <th>{!! $link('industry', 'Industri') !!}</th>
                    <th>Kontak</th>
                    <th>{!! $link('status', 'Status') !!}</th>
                    <th>Relasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clients as $client)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $client->company_name }}</div>
                            <div class="text-secondary">{{ $client->tax_id ?? '—' }}</div>
                        </td>
                        <td class="text-secondary">{{ $client->industry ?? '—' }}</td>
                        <td>
                            <div class="text-secondary">{{ $client->phone ?? '—' }}</div>
                            <div class="small">{{ $client->accountManager?->name ?? 'Tanpa AM' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $client->status === 'active' ? 'green' : ($client->status === 'prospect' ? 'yellow' : 'secondary') }}-lt">
                                {{ $statuses[$client->status] ?? $client->status }}
                            </span>
                        </td>
                        <td class="text-secondary">
                            {{ $client->contacts_count }} kontak · {{ $client->projects_count }} proyek · {{ $client->invoices_count }} invoice
                        </td>
                        <td class="text-end">
                            @can('update', $client)
                                <a href="{{ route('t.clients.edit', $client) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete', $client)
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modal-delete" data-action="{{ route('t.clients.destroy', $client) }}" data-name="{{ $client->company_name }}">
                                    Hapus
                                </button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty">
                                <div class="empty-icon"><x-ti name="inbox" class="icon" /></div>
                                <p class="empty-title">Belum ada klien</p>
                                <p class="empty-subtitle text-secondary">Ubah kata kunci atau tambah klien baru.</p>
                                @can('create', App\Models\Client::class)
                                    <div class="empty-action">
                                        <a href="{{ route('t.clients.create') }}" class="btn btn-primary">
                                            <x-ti name="plus" class="icon" /> Tambah klien
                                        </a>
                                    </div>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($clients->hasPages())
        <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-secondary">
                Menampilkan {{ $clients->firstItem() }}–{{ $clients->lastItem() }} dari {{ $clients->total() }} klien
            </p>
            <div class="ms-auto">
                {{ $clients->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

<div class="modal modal-blur fade" id="modal-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-title">Arsipkan klien?</div>
                <div><span id="modal-delete-name" class="fw-bold"></span> akan diarsipkan (soft delete) dan bisa dipulihkan.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                <form id="modal-delete-form" method="POST" action="#">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, arsipkan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('modal-delete').addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('modal-delete-form').setAttribute('action', button.getAttribute('data-action'));
    document.getElementById('modal-delete-name').textContent = button.getAttribute('data-name');
});
</script>
@endpush
