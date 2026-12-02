@extends('tabler._layout', ['title' => 'Pengiriman Webhook', 'pretitle' => 'Integrasi'])

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>Waktu</th><th>Event</th><th>URL</th><th>Status</th><th>Percobaan</th></tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td class="text-secondary">{{ $row->delivered_at?->translatedFormat('d M Y H:i') ?? ($row->next_retry_at?->translatedFormat('d M Y H:i') ?? '—') }}</td>
                        <td><span class="badge bg-blue-lt">{{ $row->webhook?->event ?? '—' }}</span></td>
                        <td class="text-truncate" style="max-width:280px">{{ $row->webhook?->url ?? '—' }}</td>
                        <td>
                            @if ($row->status_code >= 200 && $row->status_code < 300)
                                <span class="badge bg-green-lt">{{ $row->status_code }}</span>
                            @elseif ($row->status_code)
                                <span class="badge bg-red-lt">{{ $row->status_code }}</span>
                            @else
                                <span class="badge bg-secondary-lt">menunggu</span>
                            @endif
                        </td>
                        <td class="text-secondary">{{ $row->attempt }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada pengiriman.</td></tr>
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
@endsection
