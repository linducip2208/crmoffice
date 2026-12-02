@extends('tabler._layout', ['title' => 'Audit Log', 'pretitle' => 'Sistem'])

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>Waktu</th><th>Aksi</th><th>Subjek</th><th>Pengguna</th><th>IP</th></tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="text-secondary">{{ $log->created_at?->translatedFormat('d M Y H:i') ?? '—' }}</td>
                        <td><span class="badge bg-blue-lt">{{ $log->action }}</span></td>
                        <td><span class="font-monospace">{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</span></td>
                        <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                        <td class="text-secondary">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())
        <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-secondary">Menampilkan {{ $logs->firstItem() }}–{{ $logs->lastItem() }} dari {{ $logs->total() }}</p>
            <div class="ms-auto">{{ $logs->links('pagination::bootstrap-5') }}</div>
        </div>
    @endif
</div>
@endsection
