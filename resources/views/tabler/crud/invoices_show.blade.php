@extends('tabler._layout', ['title' => $row->number, 'pretitle' => 'Faktur'])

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
        <h3 class="card-title">Faktur {{ $row->number }}</h3>
        <span class="badge bg-blue-lt ms-2">{{ $row->status }}</span>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-4 col-md-2">Klien</dt><dd class="col-8 col-md-10">{{ $row->client?->company_name ?? '—' }}</dd>
            <dt class="col-4 col-md-2">Tanggal</dt><dd class="col-8 col-md-10">{{ $row->invoice_date?->translatedFormat('d M Y') }} → {{ $row->due_date?->translatedFormat('d M Y') }}</dd>
            <dt class="col-4 col-md-2">Mata uang</dt><dd class="col-8 col-md-10">{{ $row->currency?->code }}</dd>
            <dt class="col-4 col-md-2">Subtotal</dt><dd class="col-8 col-md-10 font-monospace">Rp {{ number_format((float) $row->subtotal, 0, ',', '.') }}</dd>
            <dt class="col-4 col-md-2">Diskon</dt><dd class="col-8 col-md-10 font-monospace">Rp {{ number_format((float) $row->discount_total, 0, ',', '.') }}</dd>
            <dt class="col-4 col-md-2">Pajak</dt><dd class="col-8 col-md-10 font-monospace">Rp {{ number_format((float) $row->tax_total, 0, ',', '.') }}</dd>
            <dt class="col-4 col-md-2">Total</dt><dd class="col-8 col-md-10 font-monospace fw-bold">Rp {{ number_format((float) $row->total, 0, ',', '.') }}</dd>
            <dt class="col-4 col-md-2">Terbayar</dt><dd class="col-8 col-md-10 font-monospace text-green">Rp {{ number_format((float) $row->paid_total, 0, ',', '.') }}</dd>
            <dt class="col-4 col-md-2">Sisa</dt><dd class="col-8 col-md-10 font-monospace text-red">Rp {{ number_format((float) $row->balance_due, 0, ',', '.') }}</dd>
        </dl>
    </div>
</div>
<div class="row row-deck row-cards">
    <div class="col-12 col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Item ({{ $row->items->count() }})</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Deskripsi</th><th class="text-end">Qty</th><th class="text-end">Harga</th><th class="text-end">Diskon %</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                        @forelse ($row->items as $item)
                            <tr>
                                <td>{{ $item->description }}<div class="text-secondary small">{{ $item->item?->name }}</div></td>
                                <td class="text-end">{{ $item->quantity }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                                <td class="text-end">{{ $item->discount_pct ?? 0 }}%</td>
                                <td class="text-end font-monospace">{{ number_format((float) $item->line_total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada item. Tambah lewat tombol Ubah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Pembayaran ({{ $row->payments->count() }})</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Tanggal</th><th>Metode</th><th class="text-end">Jumlah</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($row->payments as $pay)
                            <tr>
                                <td>{{ $pay->paid_at?->translatedFormat('d M Y H:i') ?? '—' }}</td>
                                <td>{{ $pay->method }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
                                <td><span class="badge bg-green-lt">{{ $pay->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-3">Belum ada pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Nota kredit terpakai ({{ $row->creditNotes->count() }})</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Nomor</th><th class="text-end">Jumlah</th><th>Dipakai</th></tr></thead>
                    <tbody>
                        @forelse ($row->creditNotes as $cn)
                            <tr>
                                <td>{{ $cn->number }}</td>
                                <td class="text-end font-monospace">{{ number_format((float) $cn->pivot->amount_applied, 0, ',', '.') }}</td>
                                <td class="text-secondary">{{ \Carbon\Carbon::parse($cn->pivot->applied_at)->translatedFormat('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-secondary py-3">Belum ada nota kredit terpakai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        @can('create', App\Models\Payment::class)
            <div class="card">
                <form method="POST" action="{{ route('t.invoices.pay', $row) }}">
                    @csrf
                    <div class="card-header"><h3 class="card-title">Catat pembayaran</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required" for="pay-amount">Jumlah</label>
                            <input type="number" id="pay-amount" name="amount" min="0" step="any" required value="{{ old('amount', (float) $row->balance_due) }}" class="form-control @error('amount') is-invalid @enderror">
                            @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label required" for="pay-method">Metode</label>
                            <input type="text" id="pay-method" name="method" value="{{ old('method', 'transfer') }}" required maxlength="60" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label required" for="pay-at">Waktu bayar</label>
                            <input type="datetime-local" id="pay-at" name="paid_at" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" required class="form-control">
                        </div>
                    </div>
                    <div class="card-footer d-flex">
                        <button type="submit" class="btn btn-success ms-auto">Simpan pembayaran</button>
                    </div>
                </form>
            </div>
        @endif
        @if ($canUpdate && ($openCredits ?? collect())->isNotEmpty())
            <div class="card mt-3">
                <form method="POST" action="{{ route('t.invoices.applyCredit', $row) }}">
                    @csrf
                    <div class="card-header"><h3 class="card-title">Terapkan nota kredit</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label required" for="cn-id">Nota kredit</label>
                            <select id="cn-id" name="credit_note_id" required class="form-select">
                                @foreach ($openCredits as $cn)
                                    <option value="{{ $cn->id }}">{{ $cn->number }} — sisa Rp {{ number_format((float) $cn->total - (float) $cn->applied_total, 0, ',', '.') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required" for="cn-amount">Jumlah</label>
                            <input type="number" id="cn-amount" name="amount" min="1" step="any" required value="{{ old('amount', min((float) $row->balance_due, (float) ($openCredits->first()->total - $openCredits->first()->applied_total))) }}" class="form-control @error('amount') is-invalid @enderror">
                            @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="card-footer d-flex">
                        <button type="submit" class="btn btn-outline-primary ms-auto">Terapkan</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
