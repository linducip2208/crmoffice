@extends('tabler._layout', ['title' => 'Gantt proyek', 'pretitle' => 'Proyek'])

@section('content')
@foreach ($projects as $project)
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ $project['name'] }}</h3>
            <span class="badge bg-secondary-lt ms-2">{{ str_replace('_', ' ', $project['status']) }}</span>
        </div>
        <div class="card-body">
            <svg id="gantt-{{ $project['id'] }}" style="width:100%"></svg>
        </div>
    </div>
@endforeach
@if ($projects->isEmpty())
    <div class="empty">
        <p class="empty-title">Belum ada proyek aktif</p>
    </div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('vendor/frappe-gantt/frappe-gantt.min.js') }}"></script>
<script>
(function () {
    var projects = @json($projects);
    function fmt(d) { var x = (d instanceof Date) ? d : new Date(d); return x.getFullYear() + '-' + String(x.getMonth() + 1).padStart(2, '0') + '-' + String(x.getDate()).padStart(2, '0'); }
    document.querySelectorAll('svg[id^=gantt-]').forEach(function (svgEl) {
        var project = projects.find(function (p) { return 'gantt-' + p.id === svgEl.id; });
        if (! project || ! project.tasks.length) return;
        var tasks = project.tasks.map(function (t) {
            return { id: String(t.id), name: t.title, start: t.start, end: t.end, progress: t.progress, dependencies: '' };
        });
        new Gantt(svgEl, tasks, {
            view_mode: 'Week', date_format: 'YYYY-MM-DD',
            on_date_change: function (task, start, end) {
                fetch(@json(route('t.gantt.move')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ task_id: parseInt(task.id, 10), start: fmt(start), end: fmt(end) })
                });
            }
        });
    });
})();
</script>
@endpush
