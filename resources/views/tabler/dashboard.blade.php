@extends('tabler._layout', ['title' => 'Dasbor', 'pretitle' => 'Ringkasan bisnis'])

@section('content')
<div class="row row-deck row-cards mb-3">
    @forelse ($kpis as $kpi)
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">{{ $kpi['label'] }}</div>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                        <span class="avatar avatar-md bg-{{ $kpi['color'] }}-lt me-3"><x-ti name="{{ $kpi['icon'] }}" class="icon" /></span>
                        <div class="h1 mb-0">{{ $kpi['value'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="empty">
                <div class="empty-icon"><x-ti name="layout-dashboard" class="icon" /></div>
                <p class="empty-title">Belum ada akses modul</p>
                <p class="empty-subtitle text-secondary">Hubungi administrator untuk hak akses.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="row row-deck row-cards">
    @foreach ($recent as $title => $items)
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ $title }}</h3></div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td>{{ $item->name ?? $item->number ?? ('#'.$item->id) }}</td>
                                    <td class="text-secondary">{{ $item->company ?? ($item->total !== null ? 'Rp '.number_format((float) $item->total, 0, ',', '.') : '') }}</td>
                                    <td class="text-end text-secondary">{{ $item->created_at?->translatedFormat('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td class="text-secondary">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
