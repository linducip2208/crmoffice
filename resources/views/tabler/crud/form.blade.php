@extends('tabler._layout', ['title' => ($row->exists ? 'Ubah' : 'Tambah').' '.mb_strtolower($cfg['title']), 'pretitle' => $cfg['pretitle']])

@section('actions')
    <a href="{{ route('t.crud.index', $resource) }}" class="btn btn-outline-secondary">
        <x-ti name="arrow-left" class="icon" /> Kembali
    </a>
@endsection

@section('content')
<form method="POST" action="{{ $row->exists ? route('t.crud.update', [$resource, $row->getKey()]) : route('t.crud.store', $resource) }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($row->exists)
        @method('PUT')
    @endif

    @foreach ($cfg['sections'] as $section)
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">{{ $section['title'] }}</h3></div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($section['fields'] as $field)
                        @php
                            $fname = $field['name'];
                            $fval = old($fname, isset($row) && isset($row->{$fname}) ? $row->{$fname} : (request()->query($fname, $field['default'] ?? null)));
                            $ferr = $errors->has($fname);
                            $req = str_contains($field['rules'] ?? '', 'required') && ! str_contains($field['rules'] ?? '', 'nullable') || ($field['required'] ?? false);
                            $col = $field['col'] ?? 'col-md-6';
                        @endphp
                        <div class="{{ $col }}">
                            @if (($field['type'] ?? 'text') === 'textarea')
                                <label class="form-label @if($req) required @endif" for="f-{{ $fname }}">{{ $field['label'] }}</label>
                                <textarea id="f-{{ $fname }}" name="{{ $fname }}" rows="{{ $field['rows'] ?? 3 }}" class="form-control @if($ferr) is-invalid @endif">{{ $fval }}</textarea>
                            @elseif (($field['type'] ?? '') === 'select')
                                <label class="form-label @if($req) required @endif" for="f-{{ $fname }}">{{ $field['label'] }}</label>
                                <select id="f-{{ $fname }}" name="{{ $fname }}" class="form-select @if($ferr) is-invalid @endif">
                                    <option value="">— Pilih —</option>
                                    @foreach (($options[$fname] ?? []) as $oid => $olabel)
                                        <option value="{{ $oid }}" @selected((string) $fval === (string) $oid)>{{ $olabel }}</option>
                                    @endforeach
                                </select>
                            @elseif (($field['type'] ?? '') === 'multiselect')
                                <label class="form-label @if($req) required @endif" for="f-{{ $fname }}">{{ $field['label'] }}</label>
                                @php $fvals = array_map('strval', (array) old($fname, $row->exists && isset($field['sync']) ? $row->{$field['sync']}()->pluck($row->{$field['sync']}()->getRelated()->getTable().'.'.$row->{$field['sync']}()->getRelated()->getKeyName())->all() : [])); @endphp
                                <select id="f-{{ $fname }}" name="{{ $fname }}[]" multiple size="5" class="form-select @if($ferr) is-invalid @endif">
                                    @foreach (($options[$fname] ?? []) as $oid => $olabel)
                                        <option value="{{ $oid }}" @selected(in_array((string) $oid, $fvals, true))>{{ $olabel }}</option>
                                    @endforeach
                                </select>
                            @elseif (($field['type'] ?? '') === 'switch')
                                <label class="form-check form-switch mt-4">
                                    <input type="checkbox" name="{{ $fname }}" value="1" class="form-check-input" @checked((bool) old($fname, $fval))>
                                    <span class="form-check-label">{{ $field['label'] }}</span>
                                </label>
                            @elseif (($field['type'] ?? '') === 'password')
                                <label class="form-label @if($req) required @endif" for="f-{{ $fname }}">{{ $field['label'] }}</label>
                                <input type="password" id="f-{{ $fname }}" name="{{ $fname }}" autocomplete="new-password" class="form-control @if($ferr) is-invalid @endif">
                            @elseif (($field['type'] ?? '') === 'file')
                                <label class="form-label @if($req) required @endif" for="f-{{ $fname }}">{{ $field['label'] }}</label>
                                @if (! empty($fval))
                                    <div class="mb-2 text-secondary small">Berkas saat ini: <span class="font-monospace">{{ $fval }}</span></div>
                                @endif
                                <input type="file" id="f-{{ $fname }}" name="{{ $fname }}" class="form-control @if($ferr) is-invalid @endif">
                            @else
                                <label class="form-label @if($req) required @endif" for="f-{{ $fname }}">{{ $field['label'] }}</label>
                                <input type="{{ $field['type'] === 'datetime' ? 'datetime-local' : $field['type'] }}" id="f-{{ $fname }}" name="{{ $fname }}"
                                    value="{{ $fval }}" @if(isset($field['maxlength'])) maxlength="{{ $field['maxlength'] }}" @endif
                                    @if(isset($field['placeholder'])) placeholder="{{ $field['placeholder'] }}" @endif
                                    class="form-control @if($field['type'] === 'color') form-control-color @endif @if($ferr) is-invalid @endif">
                            @endif
                            @if (! empty($field['help']))
                                <div class="form-hint">{{ $field['help'] }}</div>
                            @endif
                            @error($fname)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach

    @if (! empty($cfg['items']))
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Item</h3>
                <button type="button" class="btn btn-sm btn-outline-primary ms-auto" id="items-add">
                    <x-ti name="plus" class="icon" /> Tambah baris
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table" id="items-table">
                    <thead>
                        <tr>
                            @foreach ($cfg['items']['fields'] as $f)<th>{{ $f['label'] }}</th>@endforeach
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (($row->exists ? $row->{$cfg['items']['relation']} : collect()) as $idx => $item)
                            <tr>
                                <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $item->getKey() }}">
                                @foreach ($cfg['items']['fields'] as $f)
                                    <td>
                                        @if (($f['type'] ?? 'text') === 'select')
                                            <select name="items[{{ $idx }}][{{ $f['name'] }}]" class="form-select form-select-sm">
                                                <option value="">—</option>
                                                @foreach (($options['items.'.$f['name']] ?? []) as $oid => $olabel)
                                                    <option value="{{ $oid }}" @selected((string) old("items.{$idx}.{$f['name']}", $item->{$f['name']}) === (string) $oid)>{{ $olabel }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input type="{{ $f['type'] === 'number' ? 'number' : 'text' }}" name="items[{{ $idx }}][{{ $f['name'] }}]" value="{{ old("items.{$idx}.{$f['name']}", $item->{$f['name']}) }}" class="form-control form-control-sm" @if(($f['type'] ?? '') === 'number') step="any" min="0" @endif>
                                        @endif
                                    </td>
                                @endforeach
                                <td><button type="button" class="btn btn-sm btn-ghost-danger items-remove" aria-label="Hapus baris"><x-ti name="trash" class="icon" /></button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('t.crud.index', $resource) }}" class="btn btn-ghost-secondary">Batal</a>
            <button type="submit" class="btn btn-primary ms-auto">{{ $row->exists ? 'Simpan perubahan' : 'Buat' }}</button>
        </div>
    </div>
</form>
@endsection

@if (! empty($cfg['items']))
@push('scripts')
<script>
(function () {
    var tbody = document.querySelector('#items-table tbody');
    var idx = tbody.querySelectorAll('tr').length;
    var fields = @json(array_values(array_map(fn ($f) => ['name' => $f['name'], 'type' => $f['type'] ?? 'text', 'options' => $options['items.'.$f['name']] ?? null], $cfg['items']['fields'])));
    function esc(s) { return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;'); }
    document.getElementById('items-add').addEventListener('click', function () {
        var tr = document.createElement('tr');
        var html = '';
        fields.forEach(function (f) {
            var name = 'items[' + idx + '][' + f.name + ']';
            if (f.type === 'select') {
                html += '<td><select name="' + name + '" class="form-select form-select-sm"><option value="">—</option>';
                Object.entries(f.options || {}).forEach(function ([v, l]) { html += '<option value="' + esc(v) + '">' + esc(l) + '</option>'; });
                html += '</select></td>';
            } else {
                html += '<td><input type="' + (f.type === 'number' ? 'number' : 'text') + '" name="' + name + '" class="form-control form-control-sm"' + (f.type === 'number' ? ' step="any" min="0"' : '') + '></td>';
            }
        });
        html += '<td><button type="button" class="btn btn-sm btn-ghost-danger items-remove" aria-label="Hapus baris">×</button></td>';
        tr.innerHTML = html;
        tbody.appendChild(tr);
        idx++;
    });
    tbody.addEventListener('click', function (e) {
        var btn = e.target.closest('.items-remove');
        if (btn) btn.closest('tr').remove();
    });
})();
</script>
@endpush
@endif
