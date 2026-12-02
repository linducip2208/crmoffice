@extends('tabler._layout', ['title' => $title, 'pretitle' => 'Laporan'])

@section('content')
<div class="row row-deck row-cards mb-3">
    @foreach ($cards as $card)
        <div class="col-sm-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="subheader">{{ $card['label'] }}</div>
                    <div class="h1 mb-0">{{ $card['value'] }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if ($chart)
    <div class="card mb-3">
        <div class="card-body">
            <div style="position:relative;height:280px">
                <canvas id="report-chart" aria-label="{{ $title }}" role="img"></canvas>
            </div>
        </div>
    </div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    @foreach ($table['head'] as $h)
                        <th>{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($table['rows'] as $row)
                    <tr>
                        @foreach ($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ count($table['head']) }}" class="text-center text-secondary py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@if ($chart)
@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script>
(function () {
    var el = document.getElementById('report-chart');
    if (! el || typeof Chart === 'undefined') return;
    var palette = ['#059669', '#0d9488', '#34d399', '#f59e0b', '#ef4444', '#4299e1', '#8b5cf6', '#64748b'];
    new Chart(el, {
        type: @json($chart['type']),
        data: {
            labels: @json($chart['labels']),
            datasets: [{
                label: @json($chart['label']),
                data: @json($chart['data']),
                backgroundColor: @json($chart['type']) === 'doughnut' ? palette.slice(0, @json($chart['labels']) ? @json(count($chart['labels'])) : 0) : palette[0] + '99',
                borderColor: palette[0],
                borderWidth: 1,
                borderRadius: @json($chart['type']) === 'bar' ? 6 : 0,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: @json($chart['type']) === 'doughnut', position: 'bottom' } },
            scales: @json($chart['type']) === 'doughnut' ? {} : { y: { beginAtZero: true } },
        }
    });
})();
</script>
@endpush
@endif
