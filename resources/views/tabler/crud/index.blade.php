@extends('tabler._layout', ['title' => $cfg['title'], 'pretitle' => $cfg['pretitle']])

@section('actions')
    @unless (! empty($cfg['readonly']))
        @can('create', $cfg['model'])
            <a href="{{ route('t.crud.create', $resource) }}" class="btn btn-primary d-none d-sm-inline-block">
                <x-ti name="plus" class="icon" /> Tambah
            </a>
            <a href="{{ route('t.crud.create', $resource) }}" class="btn btn-primary d-sm-none btn-icon" aria-label="Tambah">
                <x-ti name="plus" class="icon" />
            </a>
        @endcan
    @endunless
@endsection

@section('content')
@php
    $nextDir = fn ($col) => ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
    $arrow = fn ($col) => $sort === $col ? ($dir === 'asc' ? '↑' : '↓') : '';
    $sortLink = fn ($col, $label) => '<a href="'.e(route('t.crud.index', array_merge([$resource], request()->query(), ['sort' => $col, 'dir' => $nextDir($col)]))).'" class="text-reset text-decoration-none">'.e($label).' '.$arrow($col).'</a>';
    $badgeColor = function ($value, $map = [], $colorAttr = null, $row = null) {
        if ($colorAttr && $row && ($c = data_get($row, $colorAttr))) {
            return 'style="background-color:'.e($c).';color:#fff"';
        }
        $v = strtolower((string) ($map[$value] ?? $value));
        $green = ['paid','lunas','active','aktif','completed','selesai','accepted','disetujui','published','terbit','yes','ya','true','1','open'];
        $red = ['overdue','jatuh tempo','failed','gagal','void','batal','cancelled','declined','ditolak','expired','kedaluwarsa','no','tidak','false','0'];
        $yellow = ['pending','tertunda','partial','sebagian','sent','terkirim','in_progress','berjalan','prospect','prospek','draft','draf'];
        foreach (['green' => $green, 'red' => $red, 'yellow' => $yellow] as $color => $words) {
            foreach ($words as $w) { if (str_contains($v, $w)) return 'bg-'.$color.'-lt'; }
        }
        return 'bg-blue-lt';
    };
    $money = function ($value, $row, $col) {
        $code = isset($col['currency']) ? data_get($row, $col['currency']) : 'IDR';
        if ($value === null || $value === '') return '—';
        $fmt = number_format((float) $value, 2, ',', '.');
        return ($code === 'IDR' ? 'Rp ' : $code.' ').$fmt;
    };
@endphp
<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('t.crud.index', $resource) }}" class="row g-2 w-100" role="search">
            @if (! empty($cfg['search']))
                <div class="col-12 col-md-{{ count($filterOptions) ? 5 : 8 }}">
                    <div class="input-icon">
                        <span class="input-icon-addon"><x-ti name="search" class="icon" /></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari…" aria-label="Cari">
                    </div>
                </div>
            @endif
            @foreach ($filterOptions as $field => $opts)
                <div class="col-6 col-md-3">
                    <select name="{{ $field }}" class="form-select" aria-label="Filter" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        @foreach ($opts as $label => $value)
                            <option value="{{ $value }}" @selected((string) request($field) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div class="col-6 col-md-auto">
                <button type="submit" class="btn btn-outline-primary w-100">Cari</button>
            </div>
            @if (request('q') || collect(array_keys($filterOptions))->contains(fn ($f) => request()->filled($f)))
                <div class="col-12 col-md-auto">
                    <a href="{{ route('t.crud.index', $resource) }}" class="btn btn-ghost-secondary w-100">Reset</a>
                </div>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    @foreach ($cfg['columns'] as $col)
                        <th>{!! in_array($col['key'], $cfg['sorts'] ?? []) && ! str_contains($col['key'], '.') ? $sortLink($col['key'], $col['label']) : e($col['label']) !!}</th>
                    @endforeach
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        @foreach ($cfg['columns'] as $col)
                            @php $val = data_get($row, $col['key']); @endphp
                            <td @if(($col['type'] ?? '') === 'progress') style="min-width:140px" @endif>
                                @if (($col['type'] ?? 'text') === 'text')
                                    <div>{{ $val ?? '—' }}</div>
                                    @if (! empty($col['sub']) && data_get($row, $col['sub']))<div class="text-secondary small">{{ data_get($row, $col['sub']) }}</div>@endif
                                @elseif ($col['type'] === 'badge')
                                    <span class="badge {{ $badgeColor($val, $col['map'] ?? [], $col['colorFrom'] ?? null, $row) }}">{{ $col['map'][$val] ?? $val ?? '—' }}</span>
                                @elseif ($col['type'] === 'money')
                                    <span class="font-monospace">{{ $money($val, $row, $col) }}</span>
                                @elseif ($col['type'] === 'date')
                                    {{ $val ? \Carbon\Carbon::parse($val)->translatedFormat('d M Y') : '—' }}
                                @elseif ($col['type'] === 'datetime')
                                    {{ $val ? \Carbon\Carbon::parse($val)->translatedFormat('d M Y H:i') : '—' }}
                                @elseif ($col['type'] === 'bool')
                                    @if ($val)<x-ti name="check" class="icon text-green" />@else<span class="text-secondary">—</span>@endif
                                @elseif ($col['type'] === 'color')
                                    <span class="badge" style="background-color:{{ e($val ?? '#999') }};color:#fff">{{ e($val ?? '—') }}</span>
                                @elseif ($col['type'] === 'progress')
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-fill"><div class="progress-bar bg-green" style="width:{{ (float) $val }}%"></div></div>
                                        <span class="text-secondary small">{{ $val }}%</span>
                                    </div>
                                @endif
                            </td>
                        @endforeach
                        <td class="text-end text-nowrap">
                            @if (! empty($cfg['detail']) && (! Gate::getPolicyFor(get_class($row)) || Gate::allows('view', $row)))
                                <a href="{{ route('t.crud.show', [$resource, $row->getKey()]) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            @endif
                            @can('update', $row)
                                <a href="{{ route('t.crud.edit', [$resource, $row->getKey()]) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @endcan
                            @can('delete', $row)
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modal-delete" data-action="{{ route('t.crud.destroy', [$resource, $row->getKey()]) }}" data-name="{{ method_exists($row, 'getDisplayName') ? $row->getDisplayName() : ('#'.$row->getKey()) }}">
                                    Hapus
                                </button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($cfg['columns']) + 1 }}">
                            <div class="empty">
                                <div class="empty-icon"><x-ti name="inbox" class="icon" /></div>
                                <p class="empty-title">Belum ada data</p>
                                <p class="empty-subtitle text-secondary">Ubah kata kunci atau tambah data baru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($rows->hasPages())
        <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-secondary">Menampilkan {{ $rows->firstItem() }}–{{ $rows->lastItem() }} dari {{ $rows->total() }}</p>
            <div class="ms-auto">{{ $rows->links('pagination::bootstrap-5') }}</div>
        </div>
    @endif
</div>

<div class="modal modal-blur fade" id="modal-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-title">Arsipkan data?</div>
                <div><span id="modal-delete-name" class="fw-bold"></span> akan diarsipkan dan bisa dipulihkan.</div>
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
