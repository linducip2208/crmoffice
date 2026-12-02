<?php

namespace App\Http\Controllers\Tabler;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Currency;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Client::class);

        $sorts = ['company_name', 'industry', 'status', 'created_at'];
        $sort = in_array($request->get('sort'), $sorts, true) ? $request->get('sort') : 'company_name';
        $dir = $request->get('dir') === 'desc' ? 'desc' : 'asc';

        $clients = Client::query()
            ->with(['accountManager', 'defaultCurrency'])
            ->withCount(['contacts', 'projects', 'invoices'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $request->get('q')).'%';
                $query->where(fn ($w) => $w
                    ->where('company_name', 'like', $q)
                    ->orWhere('industry', 'like', $q)
                    ->orWhere('phone', 'like', $q)
                    ->orWhere('tax_id', 'like', $q));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->get('status')))
            ->orderBy($sort, $dir)
            ->paginate(15)
            ->withQueryString();

        return view('tabler.clients.index', [
            'clients' => $clients,
            'sort' => $sort,
            'dir' => $dir,
            'statuses' => ['active' => 'Aktif', 'inactive' => 'Nonaktif', 'prospect' => 'Prospek'],
        ]);
    }

    public function create()
    {
        $this->authorize('create', Client::class);

        return view('tabler.clients.form', [
            'client' => new Client(['status' => 'active', 'default_language' => 'id']),
            'managers' => User::where('is_active', true)->orderBy('name')->pluck('name', 'id'),
            'currencies' => Currency::orderBy('code')->pluck('code', 'id'),
            'baseCurrencyId' => Currency::where('is_base', true)->value('id'),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Client::class);

        $data = $this->validated($request);
        $client = Client::create($data);

        return redirect()->route('t.clients.index')->with('success', "Klien {$client->company_name} berhasil dibuat.");
    }

    public function edit(Client $client)
    {
        $this->authorize('update', $client);

        return view('tabler.clients.form', [
            'client' => $client,
            'managers' => User::where('is_active', true)->orderBy('name')->pluck('name', 'id'),
            'currencies' => Currency::orderBy('code')->pluck('code', 'id'),
            'baseCurrencyId' => Currency::where('is_base', true)->value('id'),
        ]);
    }

    public function update(Request $request, Client $client)
    {
        $this->authorize('update', $client);

        $client->update($this->validated($request, $client));

        return redirect()->route('t.clients.index')->with('success', "Klien {$client->company_name} berhasil diperbarui.");
    }

    public function destroy(Client $client)
    {
        $this->authorize('delete', $client);

        $name = $client->company_name;
        $client->delete();

        return redirect()->route('t.clients.index')->with('success', "Klien {$name} diarsipkan.");
    }

    private function validated(Request $request, ?Client $client = null): array
    {
        if ($request->filled('website') && ! preg_match('#^https?://#i', $request->get('website'))) {
            $request->merge(['website' => 'https://'.$request->get('website')]);
        }

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'tax_id' => ['nullable', 'string', 'max:60'],
            'account_manager_id' => ['nullable', 'exists:users,id'],
            'default_currency_id' => ['required', 'exists:currencies,id'],
            'default_language' => ['required', 'in:id,en'],
            'status' => ['required', 'in:active,inactive,prospect'],
            'billing_address' => ['nullable', 'string'],
            'billing_city' => ['nullable', 'string', 'max:120'],
            'billing_state' => ['nullable', 'string', 'max:120'],
            'billing_country' => ['nullable', 'string', 'max:2'],
            'billing_postal' => ['nullable', 'string', 'max:20'],
            'shipping_address' => ['nullable', 'string'],
            'shipping_city' => ['nullable', 'string', 'max:120'],
            'shipping_state' => ['nullable', 'string', 'max:120'],
            'shipping_country' => ['nullable', 'string', 'max:2'],
            'shipping_postal' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string'],
        ], [], [
            'company_name' => 'Nama perusahaan',
            'default_currency_id' => 'Mata uang',
            'default_language' => 'Bahasa',
        ]);

        return $data;
    }
}
