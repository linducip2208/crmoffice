@extends('tabler._layout', ['title' => 'Laporan waktu', 'pretitle' => 'Laporan'])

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

<div class="card mb-3">
    <div class="card-header">
        <form method="GET" action="{{ route('t.reports.show', 'time') }}" class="d-flex gap-2 align-items-end">
            <div>
                <label class="form-label" for="f-month">Bulan</label>
                <input type="month" id="f-month" name="month" value="{{ sprintf('%04d-%02d', $y, $m) }}" class="form-control" onchange="this.form.submit()">
            </div>
            <noscript><button class="btn btn-primary" type="submit">Tampilkan</button></noscript>
        </form>
    </div>
    <div class="card-header"><h3 class="card-title">Jam per pengguna</h3></div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Pengguna</th><th class="text-end">Jam</th></tr></thead>
            <tbody>
                @forelse ($byUser as $row)
                    <tr><td>{{ $row[0] }}</td><td class="text-end">{{ $row[1] }}</td></tr>
                @empty
                    <tr><td colspan="2" class="text-center text-secondary py-4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
