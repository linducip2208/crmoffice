<x-mail::message>
# Halo {{ $contact->first_name ?? $contact->full_name ?? $contact->email }},

Anda diundang untuk mengakses **Portal Customer** {{ config('app.name') }}.

Melalui portal, Anda dapat melihat invoice, proyek, dan membuat tiket bantuan.

<x-mail::button :url="$acceptUrl">
Terima Undangan & Buat Password
</x-mail::button>

Atau salin link berikut ke browser Anda:

{{ $acceptUrl }}

@if($expiresAt)
**Link berlaku hingga:** {{ \Carbon\Carbon::parse($expiresAt)->format('d M Y H:i') }} (48 jam).
@endif

Abaikan email ini jika Anda tidak merasa mendaftar.

Terima kasih,

{{ config('app.name') }}
</x-mail::message>
