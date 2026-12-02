@extends('tabler._layout', ['title' => 'Profil saya', 'pretitle' => 'Akun'])

@section('content')
<form method="POST" action="{{ route('t.profile.update') }}">
    @csrf
    @method('PUT')
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Data diri</h3></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required" for="p-name">Nama</label>
                    <input type="text" id="p-name" name="name" value="{{ old('name', $user->name) }}" required class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required" for="p-email">Email</label>
                    <input type="email" id="p-email" name="email" value="{{ old('email', $user->email) }}" required class="form-control @error('email') is-invalid @enderror">
                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="p-phone">Telepon</label>
                    <input type="tel" id="p-phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="p-job">Jabatan</label>
                    <input type="text" id="p-job" name="job_title" value="{{ old('job_title', $user->job_title) }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label required" for="p-locale">Bahasa</label>
                    <select id="p-locale" name="locale" class="form-select" required>
                        <option value="id" @selected(old('locale', $user->locale) === 'id')>Indonesia</option>
                        <option value="en" @selected(old('locale', $user->locale) === 'en')>English</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label required" for="p-tz">Zona waktu</label>
                    <input type="text" id="p-tz" name="timezone" value="{{ old('timezone', $user->timezone) }}" required class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="p-pass">Password baru (kosongkan bila tak diubah)</label>
                    <input type="password" id="p-pass" name="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Notifikasi</h3></div>
        <div class="card-body">
            <div class="row g-3">
                @php $prefs = $user->notification_preferences ?? []; @endphp
                @foreach ($keys as $k => $label)
                    @php [$event, $channel] = explode('|', $k); @endphp
                    <div class="col-md-4">
                        <label class="form-check form-switch">
                            <input type="checkbox" name="notif[]" value="{{ $k }}" class="form-check-input" @checked($prefs[$event][$channel] ?? true)>
                            <span class="form-check-label">{{ $label }}</span>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card-footer d-flex">
            <button type="submit" class="btn btn-primary ms-auto">Simpan perubahan</button>
        </div>
    </div>
</form>
@endsection
