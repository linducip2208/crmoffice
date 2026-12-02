@extends('tabler._layout', ['title' => 'Pengaturan AI', 'pretitle' => 'Integrasi'])

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Provider LLM</h3>
        <span class="card-subtitle ms-2">Kunci API tidak pernah ditampilkan di sini.</span>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>Nama</th><th>Format</th><th>Model default</th><th>Status kunci</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($providers as $provider)
                    <tr>
                        <td class="fw-bold">{{ $provider->name }}</td>
                        <td class="text-secondary">{{ $provider->api_format }}</td>
                        <td class="text-secondary">{{ $provider->extra_config['default_model'] ?? '—' }}</td>
                        <td>
                            @if ($provider->api_key)
                                <span class="badge bg-green-lt">terisi</span>
                            @else
                                <span class="badge bg-red-lt">kosong</span>
                            @endif
                        </td>
                        <td>
                            @if ($provider->is_active)
                                <span class="badge bg-green-lt">aktif</span>
                            @else
                                <span class="badge bg-secondary-lt">nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('t.ai.toggle', $provider) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $provider->is_active ? 'btn-outline-danger' : 'btn-outline-primary' }}">
                                    {{ $provider->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada provider LLM. Tambah dan kelola kunci via <a href="/admin/providers">panel Filament</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer text-secondary">
        Pembuatan provider baru dan pengisian kunci API dilakukan di <a href="/admin/providers">panel Filament</a> karena angka sensitif tidak boleh melewati form biasa.
    </div>
</div>
@endsection
