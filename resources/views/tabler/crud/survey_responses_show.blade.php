@extends('tabler._layout', ['title' => 'Jawaban survei', 'pretitle' => 'Pemasaran'])

@section('actions')
    <a href="{{ route('t.crud.index', $resource) }}" class="btn btn-outline-secondary">
        <x-ti name="arrow-left" class="icon" /> Kembali
    </a>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ $row->survey?->title ?? '—' }}</h3>
        <span class="text-secondary ms-2">{{ $row->contact?->name ?? $row->contact?->email ?? 'Anonim' }}</span>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-4 col-md-2">Dikirim</dt><dd class="col-8 col-md-10">{{ $row->submitted_at?->translatedFormat('d M Y H:i') ?? '—' }}</dd>
            <dt class="col-4 col-md-2">IP</dt><dd class="col-8 col-md-10 font-monospace">{{ $row->ip_address ?? '—' }}</dd>
            <dt class="col-4 col-md-2">Token</dt><dd class="col-8 col-md-10 font-monospace">{{ $row->anonymous_token ?? '—' }}</dd>
        </dl>
    </div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title">Jawaban ({{ $row->answers->count }})</h3></div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Pertanyaan</th><th>Jawaban</th></tr></thead>
            <tbody>
                @forelse ($row->answers as $answer)
                    <tr>
                        <td class="fw-bold" style="max-width:280px">{{ $answer->question?->question ?? '—' }}</td>
                        <td style="white-space:pre-wrap">{{ is_array($answer->answer) ? implode(', ', $answer->answer) : $answer->answer }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center text-secondary py-4">Belum ada jawaban.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
