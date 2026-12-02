@extends('tabler._layout', ['title' => $row->number.' — '.$row->subject, 'pretitle' => 'Tiket'])

@section('actions')
    <a href="{{ route('t.crud.index', $resource) }}" class="btn btn-outline-secondary">
        <x-ti name="arrow-left" class="icon" /> Kembali
    </a>
    @if ($canUpdate)
        <a href="{{ route('t.crud.edit', [$resource, $row->getKey()]) }}" class="btn btn-primary">Ubah</a>
    @endif
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12 col-lg-8">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ $row->subject }}</h3>
                <span class="badge bg-blue-lt ms-2">{{ $row->status?->name }}</span>
                <span class="badge bg-yellow-lt ms-1">{{ $row->priority?->name }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-4 col-md-2">Nomor</dt><dd class="col-8 col-md-10 font-monospace">{{ $row->number }}</dd>
                    <dt class="col-4 col-md-2">Klien</dt><dd class="col-8 col-md-10">{{ $row->client?->company_name ?? '—' }}</dd>
                    <dt class="col-4 col-md-2">Departemen</dt><dd class="col-8 col-md-10">{{ $row->department?->name ?? '—' }}</dd>
                    <dt class="col-4 col-md-2">Petugas</dt><dd class="col-8 col-md-10">{{ $row->assignee?->name ?? 'Belum ditugaskan' }}</dd>
                    <dt class="col-4 col-md-2">Dibuat</dt><dd class="col-8 col-md-10">{{ $row->created_at?->translatedFormat('d M Y H:i') }}</dd>
                </dl>
                @if ($row->body)
                    <div class="border rounded p-3 mt-2 bg-light">{{ $row->body }}</div>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Percakapan ({{ $row->replies->count() }})</h3></div>
            <div class="card-body">
                @forelse ($row->replies->sortBy('created_at') as $reply)
                    <div class="d-flex gap-2 mb-3">
                        <span class="avatar avatar-sm">{{ mb_substr($reply->user?->name ?? '?', 0, 1) }}</span>
                        <div class="flex-fill">
                            <div class="d-flex gap-2 align-items-baseline">
                                <strong>{{ $reply->user?->name ?? 'Sistem' }}</strong>
                                @if ($reply->is_internal)<span class="badge bg-yellow-lt">internal</span>@endif
                                <span class="text-secondary small">{{ $reply->created_at?->translatedFormat('d M Y H:i') }}</span>
                            </div>
                            <div class="mt-1" style="white-space:pre-wrap">{{ $reply->body }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada balasan.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        @if ($canUpdate)
            <div class="card mb-3">
                <form method="POST" action="{{ route('t.tickets.reply', $row) }}">
                    @csrf
                    <div class="card-header"><h3 class="card-title">Balas tiket</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required" for="reply-body">Balasan</label>
                            <textarea id="reply-body" name="body" rows="5" required class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
                            @error('body')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <label class="form-check form-switch">
                            <input type="checkbox" name="is_internal" value="1" class="form-check-input" @checked(old('is_internal'))>
                            <span class="form-check-label">Catatan internal (tidak terlihat klien)</span>
                        </label>
                    </div>
                    <div class="card-footer d-flex">
                        <button type="submit" class="btn btn-primary ms-auto">Kirim balasan</button>
                    </div>
                </form>
            </div>
        @endif
        <div class="card">
            <div class="card-header"><h3 class="card-title">Ubah status cepat</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('t.tickets.status', $row) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="q-status">Status</label>
                        <select id="q-status" name="status_id" class="form-select" onchange="this.form.submit()">
                            @foreach (\App\Models\TicketStatus::orderBy('order')->pluck('name', 'id') as $id => $name)
                                <option value="{{ $id }}" @selected($row->status_id == $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <noscript><button class="btn btn-primary w-100" type="submit">Simpan</button></noscript>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
