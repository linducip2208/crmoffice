@extends('tabler._layout', [
    'title' => ($client->exists ? 'Ubah' : 'Tambah').' klien',
    'pretitle' => 'Master Data / Klien',
])

@section('actions')
    <a href="{{ route('t.clients.index') }}" class="btn btn-outline-secondary">
        <x-ti name="arrow-left" class="icon" /> Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ $client->exists ? route('t.clients.update', $client) : route('t.clients.store') }}" novalidate>
    @csrf
    @if ($client->exists)
        @method('PUT')
    @endif

    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Perusahaan</h3></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label required" for="f-company">Nama perusahaan</label>
                    <input type="text" id="f-company" name="company_name" value="{{ old('company_name', $client->company_name) }}" maxlength="255" required autofocus
                        class="form-control @error('company_name') is-invalid @enderror">
                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="f-industry">Industri</label>
                    <input type="text" id="f-industry" name="industry" value="{{ old('industry', $client->industry) }}" maxlength="120"
                        class="form-control @error('industry') is-invalid @enderror">
                    @error('industry')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="f-website">Website</label>
                    <input type="url" id="f-website" name="website" value="{{ old('website', $client->website) }}" maxlength="255" placeholder="https://contoh.id"
                        class="form-control @error('website') is-invalid @enderror">
                    @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="f-phone">Telepon</label>
                    <input type="tel" id="f-phone" name="phone" value="{{ old('phone', $client->phone) }}" maxlength="40"
                        class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="f-tax">NPWP / Tax ID</label>
                    <input type="text" id="f-tax" name="tax_id" value="{{ old('tax_id', $client->tax_id) }}" maxlength="60"
                        class="form-control @error('tax_id') is-invalid @enderror">
                    @error('tax_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Pengaturan akun</h3></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label" for="f-am">Account manager</label>
                    <select id="f-am" name="account_manager_id" class="form-select @error('account_manager_id') is-invalid @enderror">
                        <option value="">— Tanpa AM —</option>
                        @foreach ($managers as $id => $name)
                            <option value="{{ $id }}" @selected((string) old('account_manager_id', $client->account_manager_id) === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('account_manager_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label required" for="f-cur">Mata uang default</label>
                    <select id="f-cur" name="default_currency_id" required class="form-select @error('default_currency_id') is-invalid @enderror">
                        @foreach ($currencies as $id => $code)
                            <option value="{{ $id }}" @selected((string) old('default_currency_id', $client->default_currency_id ?? $baseCurrencyId) === (string) $id)>{{ $code }}</option>
                        @endforeach
                    </select>
                    @error('default_currency_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label required" for="f-lang">Bahasa</label>
                    <select id="f-lang" name="default_language" required class="form-select @error('default_language') is-invalid @enderror">
                        <option value="id" @selected(old('default_language', $client->default_language) === 'id')>Indonesia</option>
                        <option value="en" @selected(old('default_language', $client->default_language) === 'en')>English</option>
                    </select>
                    @error('default_language')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label required" for="f-status">Status</label>
                    <select id="f-status" name="status" required class="form-select @error('status') is-invalid @enderror">
                        <option value="active" @selected(old('status', $client->status) === 'active')>Aktif</option>
                        <option value="inactive" @selected(old('status', $client->status) === 'inactive')>Nonaktif</option>
                        <option value="prospect" @selected(old('status', $client->status) === 'prospect')>Prospek</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label" for="f-notes">Catatan internal</label>
                    <textarea id="f-notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $client->notes) }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        @foreach (['billing' => 'Alamat tagihan', 'shipping' => 'Alamat pengiriman'] as $prefix => $title)
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">{{ $title }}</h3></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="f-{{ $prefix }}-addr">Alamat</label>
                                <textarea id="f-{{ $prefix }}-addr" name="{{ $prefix }}_address" rows="2" class="form-control">{{ old($prefix.'_address', $client->{$prefix.'_address'}) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-{{ $prefix }}-city">Kota</label>
                                <input type="text" id="f-{{ $prefix }}-city" name="{{ $prefix }}_city" value="{{ old($prefix.'_city', $client->{$prefix.'_city'}) }}" maxlength="120" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-{{ $prefix }}-state">Provinsi</label>
                                <input type="text" id="f-{{ $prefix }}-state" name="{{ $prefix }}_state" value="{{ old($prefix.'_state', $client->{$prefix.'_state'}) }}" maxlength="120" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-{{ $prefix }}-country">Negara (2 huruf)</label>
                                <input type="text" id="f-{{ $prefix }}-country" name="{{ $prefix }}_country" value="{{ old($prefix.'_country', $client->{$prefix.'_country'}) }}" maxlength="2" placeholder="ID" class="form-control @error($prefix.'_country') is-invalid @enderror">
                                @error($prefix.'_country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="f-{{ $prefix }}-postal">Kode pos</label>
                                <input type="text" id="f-{{ $prefix }}-postal" name="{{ $prefix }}_postal" value="{{ old($prefix.'_postal', $client->{$prefix.'_postal'}) }}" maxlength="20" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('t.clients.index') }}" class="btn btn-ghost-secondary">Batal</a>
            <button type="submit" class="btn btn-primary ms-auto">{{ $client->exists ? 'Simpan perubahan' : 'Buat klien' }}</button>
        </div>
    </div>
</form>
@endsection
