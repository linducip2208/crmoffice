@extends('tabler._layout', ['title' => 'Kanban prospek', 'pretitle' => 'CRM'])

@section('content')
<div class="card">
    <div class="card-body p-2">
        <div class="d-flex gap-3 overflow-auto pb-2" id="kanban-board">
            @foreach ($columns as $col)
                <div class="flex-shrink-0 rounded border bg-light" style="width:280px" data-status-id="{{ $col['status']->id }}">
                    <div class="d-flex align-items-center gap-2 px-3 py-2 border-bottom">
                        <span class="badge" style="background-color:{{ e($col['status']->color ?? '#6b7280') }};color:#fff">{{ e($col['status']->name) }}</span>
                        <span class="text-secondary small">{{ $col['leads']->count() }}</span>
                        <span class="text-secondary small ms-auto">Rp {{ number_format($col['total'], 0, ',', '.') }}</span>
                    </div>
                    <div class="kanban-list p-2 d-flex flex-column gap-2" data-status-id="{{ $col['status']->id }}" style="min-height:120px">
                        @foreach ($col['leads'] as $lead)
                            <div class="card card-sm kanban-card" draggable="true" data-lead-id="{{ $lead->id }}" style="cursor:grab">
                                <div class="card-body p-2">
                                    <div class="fw-bold text-truncate">{{ $lead->name }}</div>
                                    @if ($lead->company)<div class="text-secondary small">{{ $lead->company }}</div>@endif
                                    @if ($lead->estimated_value)<div class="small text-success fw-bold">Rp {{ number_format($lead->estimated_value, 0, ',', '.') }}</div>@endif
                                    <div class="d-flex justify-content-between small mt-1">
                                        <span class="badge bg-secondary-lt">{{ $lead->source?->name ?? '—' }}</span>
                                        <span class="text-secondary">{{ $lead->assignedTo?->name ?? '' }}</span>
                                    </div>
                                    <form method="POST" action="{{ route('t.kanban.move') }}" class="mt-2 d-flex gap-1 kanban-move-form">
                                        @csrf
                                        <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                                        <select name="status_id" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Pindah status {{ $lead->name }}">
                                            @foreach ($columns as $opt)
                                                <option value="{{ $opt['status']->id }}" @selected($opt['status']->id === $col['status']->id)>{{ $opt['status']->name }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var dragged = null;
    document.querySelectorAll('.kanban-card').forEach(function (card) {
        card.addEventListener('dragstart', function (e) { dragged = card; e.dataTransfer.effectAllowed = 'move'; });
        card.addEventListener('dragend', function () { dragged = null; });
    });
    document.querySelectorAll('.kanban-list').forEach(function (list) {
        list.addEventListener('dragover', function (e) { e.preventDefault(); list.classList.add('border', 'border-primary'); });
        list.addEventListener('dragleave', function () { list.classList.remove('border', 'border-primary'); });
        list.addEventListener('drop', function (e) {
            e.preventDefault();
            list.classList.remove('border', 'border-primary');
            if (! dragged) return;
            var leadId = dragged.getAttribute('data-lead-id');
            var statusId = list.getAttribute('data-status-id');
            fetch(@json(route('t.kanban.move')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ lead_id: parseInt(leadId, 10), status_id: parseInt(statusId, 10) })
            }).then(function () { window.location.reload(); });
        });
    });
})();
</script>
@endpush
