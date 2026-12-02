@extends('tabler._layout', ['title' => 'Pengaturan', 'pretitle' => 'Sistem'])

@section('content')
<form method="POST" action="{{ route('t.settings.update') }}">
    @csrf
    @method('PUT')
    @foreach ($groups as $group => $settings)
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">{{ $group ?: 'Umum' }}</h3></div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($settings as $setting)
                        <div class="col-md-6">
                            @if ($setting->is_encrypted)
                                <label class="form-label">{{ $setting->key }}</label>
                                <input type="text" class="form-control" value="•••••• (terenkripsi — ubah via panel Filament)" disabled>
                            @elseif ($setting->type === 'bool' || $setting->type === 'boolean')
                                <label class="form-check form-switch mt-4">
                                    <input type="checkbox" name="s_{{ $setting->id }}" value="1" class="form-check-input" @checked((bool) $setting->value)>
                                    <span class="form-check-label">{{ $setting->key }}</span>
                                </label>
                            @elseif ($setting->type === 'int' || $setting->type === 'integer')
                                <label class="form-label" for="s-{{ $setting->id }}">{{ $setting->key }}</label>
                                <input type="number" id="s-{{ $setting->id }}" name="s_{{ $setting->id }}" value="{{ old('s_'.$setting->id, $setting->value) }}" class="form-control">
                            @else
                                <label class="form-label" for="s-{{ $setting->id }}">{{ $setting->key }}</label>
                                <input type="text" id="s-{{ $setting->id }}" name="s_{{ $setting->id }}" value="{{ old('s_'.$setting->id, $setting->value) }}" class="form-control">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
    <div class="card">
        <div class="card-footer d-flex">
            <button type="submit" class="btn btn-primary ms-auto">Simpan pengaturan</button>
        </div>
    </div>
</form>
@endsection
