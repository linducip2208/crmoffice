@extends('tabler._layout', ['title' => 'Kalender '. $start->translatedFormat('F Y'), 'pretitle' => 'Sistem'])

@section('actions')
    <a href="{{ route('t.crud.create', 'calendar_events') }}" class="btn btn-primary d-none d-sm-inline-block">
        <x-ti name="plus" class="icon" /> Tambah agenda
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center">
        @php
            $prev = $start->copy()->subMonth()->format('Y-m');
            $next = $start->copy()->addMonth()->format('Y-m');
        @endphp
        <a href="{{ route('t.calendar', ['month' => $prev]) }}" class="btn btn-outline-secondary" aria-label="Bulan lalu">‹</a>
        <h3 class="card-title mb-0 mx-3">{{ $start->translatedFormat('F Y') }}</h3>
        <a href="{{ route('t.calendar', ['month' => $next]) }}" class="btn btn-outline-secondary" aria-label="Bulan depan">›</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered card-table mb-0">
            <thead>
                <tr>
                    @foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)
                        <th class="text-center" style="width:14.28%">{{ $d }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($weeks as $week)
                    <tr>
                        @foreach ($week as $day)
                            <td class="{{ $day['outside'] ? 'bg-light text-secondary' : '' }}" style="height:110px;vertical-align:top">
                                <div class="small fw-bold mb-1">{{ $day['date']->day }}</div>
                                @foreach ($day['events']->take(3) as $event)
                                    <a href="{{ route('t.crud.edit', ['calendar_events', $event->id]) }}" class="badge bg-blue-lt text-truncate d-block mb-1" style="max-width:100%" title="{{ $event->title }}">
                                        {{ $event->starts_at->format('H:i') }} {{ $event->title }}
                                    </a>
                                @endforeach
                                @if ($day['events']->count() > 3)
                                    <span class="small text-secondary">+{{ $day['events']->count() - 3 }} lagi</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
