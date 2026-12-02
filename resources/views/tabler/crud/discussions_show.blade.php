@extends('tabler._layout', ['title' => $row->subject, 'pretitle' => 'Diskusi'])

@section('actions')
    <a href="{{ route('t.crud.index', $resource) }}" class="btn btn-outline-secondary">
        <x-ti name="arrow-left" class="icon" /> Kembali
    </a>
    @if ($canUpdate)
        <a href="{{ route('t.crud.edit', [$resource, $row->getKey()]) }}" class="btn btn-primary">Ubah</a>
    @endif
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ $row->subject }}</h3>
        <span class="text-secondary ms-2">{{ $row->project?->name }}</span>
        @if ($row->is_visible_to_customer)<span class="badge bg-green-lt ms-2">terlihat klien</span>@endif
    </div>
    <div class="card-body">
        <div class="d-flex gap-2 mb-3">
            <span class="avatar avatar-sm">{{ mb_substr($row->user?->name ?? '?', 0, 1) }}</span>
            <div>
                <div class="fw-bold">{{ $row->user?->name ?? 'Sistem' }} <span class="text-secondary small">{{ $row->created_at?->translatedFormat('d M Y H:i') }}</span></div>
            </div>
        </div>
        @foreach ($row->replies->sortBy('created_at') as $reply)
            <div class="d-flex gap-2 mb-3 ps-4 border-start">
                <span class="avatar avatar-sm">{{ mb_substr($reply->user?->name ?? '?', 0, 1) }}</span>
                <div class="flex-fill">
                    <div class="fw-bold">{{ $reply->user?->name ?? 'Sistem' }} <span class="text-secondary small">{{ $reply->created_at?->translatedFormat('d M Y H:i') }}</span></div>
                    <div class="mt-1" style="white-space:pre-wrap">{{ $reply->body }}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@if ($canUpdate)
    <div class="card">
        <form method="POST" action="{{ route('t.discussions.reply', $row) }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Balas diskusi</h3></div>
            <div class="card-body">
                <label class="form-label required" for="reply-body">Balasan</label>
                <textarea id="reply-body" name="body" rows="4" required class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
                @error('body')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="card-footer d-flex">
                <button type="submit" class="btn btn-primary ms-auto">Kirim balasan</button>
            </div>
        </form>
    </div>
@endif
@endsection
