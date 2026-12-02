@extends('tabler._layout', ['title' => 'Web-to-Lead', 'pretitle' => 'CRM'])

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Endpoint publik</h3></div>
            <div class="card-body">
                <p class="text-secondary">Kirim POST JSON ke endpoint berikut untuk membuat prospek otomatis (dibatasi 10x/jam per IP).</p>
                <div class="font-monospace bg-light border rounded p-2 mb-3">POST {{ $endpoint }}</div>
                <h4>Field yang diterima</h4>
                <ul class="mb-0">
                    <li><code>name</code> — wajib, maks 180 karakter</li>
                    <li><code>company</code>, <code>phone</code>, <code>website</code>, <code>description</code> — opsional</li>
                    <li><code>email</code> — opsional, format email</li>
                    <li><code>source</code> — opsional, nama sumber (dibuat otomatis bila belum ada)</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Contoh form HTML</h3></div>
            <div class="card-body">
<pre class="bg-dark text-white rounded p-3" style="white-space:pre-wrap">&lt;form action="{{ $endpoint }}" method="POST"&gt;
  &lt;input name="name" required maxlength="180"&gt;
  &lt;input name="company"&gt;
  &lt;input name="email" type="email"&gt;
  &lt;input name="phone"&gt;
  &lt;input name="website" type="url"&gt;
  &lt;textarea name="description"&gt;&lt;/textarea&gt;
  &lt;input name="source" value="Website"&gt;
  &lt;button&gt;Kirim&lt;/button&gt;
&lt;/form&gt;</pre>
            </div>
        </div>
    </div>
</div>
@endsection
