<?php

namespace App\Http\Controllers\Tabler;

use App\Http\Controllers\Controller;
use App\Services\NumberSequence;
use App\Tabler\Registry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CrudController extends Controller
{
    private function config(string $resource): array
    {
        $cfg = Registry::get($resource);
        abort_if(! $cfg || ($cfg['custom'] ?? false), 404);

        return $cfg;
    }

    private function guard(string $ability, string $resource, $model = null): void
    {
        $cfg = Registry::get($resource);
        $policy = $cfg ? Gate::getPolicyFor($cfg['model']) : null;
        if ($policy) {
            Gate::authorize($ability, $model ?? $cfg['model']);
        }
    }

    private function value($row, string $key)
    {
        return data_get($row, $key);
    }

    public function index(Request $request, string $resource)
    {
        $cfg = $this->config($resource);
        $this->guard('viewAny', $resource);
        $model = $cfg['model'];

        $query = $model::query();
        if (! empty($cfg['with'])) {
            $query->with($cfg['with']);
        }
        if (! empty($cfg['counts'])) {
            $query->withCount($cfg['counts']);
        }

        if ($request->filled('q') && ! empty($cfg['search'])) {
            $q = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $request->get('q')).'%';
            $query->where(function ($w) use ($cfg, $q) {
                foreach ($cfg['search'] as $i => $col) {
                    $method = $i === 0 ? 'where' : 'orWhere';
                    if (str_contains($col, '.')) {
                        [$rel, $attr] = explode('.', $col, 2);
                        $w->{$method === 'where' ? 'whereHas' : 'orWhereHas'}($rel, fn ($r) => $r->where($attr, 'like', $q));
                    } else {
                        $w->{$method}($col, 'like', $q);
                    }
                }
            });
        }

        foreach ($cfg['filters'] ?? [] as $field => $filter) {
            if ($request->filled($field)) {
                $query->where($field, $request->get($field));
            }
        }

        $sorts = $cfg['sorts'] ?? ['created_at'];
        $sort = in_array($request->get('sort'), $sorts, true) ? $request->get('sort') : ($cfg['defaultSort'][0] ?? 'created_at');
        $dir = $request->get('dir') === 'asc' ? 'asc' : ($cfg['defaultSort'][1] ?? 'desc');
        $query->orderBy($sort, $dir);

        $rows = $query->paginate(15)->withQueryString();

        $filterOptions = [];
        foreach ($cfg['filters'] ?? [] as $field => $filter) {
            $filterOptions[$field] = is_callable($filter['options']) ? ($filter['options'])() : $filter['options'];
        }

        return view('tabler.crud.index', compact('cfg', 'rows', 'sort', 'dir', 'filterOptions') + ['resource' => $resource]);
    }

    public function create(string $resource)
    {
        $cfg = $this->config($resource);
        abort_if(! empty($cfg['readonly']), 404);
        $this->guard('create', $resource);
        $model = new $cfg['model'];

        return view('tabler.crud.form', [
            'cfg' => $cfg, 'resource' => $resource, 'row' => $model,
            'options' => $this->fieldOptions($cfg),
        ]);
    }

    public function store(Request $request, string $resource)
    {
        $cfg = $this->config($resource);
        abort_if(! empty($cfg['readonly']), 404);
        $this->guard('create', $resource);
        $model = $cfg['model'];

        $data = $this->prepared($request, $cfg);

        if (! empty($cfg['auto_user'])) {
            foreach ($cfg['auto_user'] as $field) {
                $data[$field] ??= auth()->id();
            }
        }
        foreach ($cfg['defaults'] ?? [] as $field => $value) {
            $data[$field] ??= $value === '__peek:invoice'
                ? NumberSequence::peek('invoice')
                : $value;
        }

        $row = $model::create($data);
        $this->syncRelations($request, $cfg, $row);
        $this->syncItems($request, $cfg, $row);

        return redirect()->route('t.crud.index', $resource)->with('success', 'Data berhasil dibuat.');
    }

    public function edit(string $resource, int $id)
    {
        $cfg = $this->config($resource);
        abort_if(! empty($cfg['readonly']), 404);
        $row = $cfg['model']::findOrFail($id);
        $this->guard('update', $resource, $row);

        return view('tabler.crud.form', [
            'cfg' => $cfg, 'resource' => $resource, 'row' => $row,
            'options' => $this->fieldOptions($cfg),
        ]);
    }

    public function show(string $resource, int $id)
    {
        $cfg = $this->config($resource);
        abort_unless(! empty($cfg['detail']), 404);
        $row = $cfg['model']::with($cfg['detail']['with'] ?? [])->findOrFail($id);
        $this->guard('view', $resource, $row);
        $policy = Gate::getPolicyFor($cfg['model']);
        $canUpdate = ! $policy || Gate::allows('update', $row);
        $extra = isset($cfg['detail']['data']) ? call_user_func($cfg['detail']['data'], $row) : [];

        return view($cfg['detail']['view'], array_merge(['cfg' => $cfg, 'resource' => $resource, 'row' => $row, 'canUpdate' => $canUpdate], $extra));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $cfg = $this->config($resource);
        abort_if(! empty($cfg['readonly']), 404);
        $row = $cfg['model']::findOrFail($id);
        $this->guard('update', $resource, $row);

        $data = $this->prepared($request, $cfg, $row);
        $row->update($data);
        $this->syncRelations($request, $cfg, $row);
        $this->syncItems($request, $cfg, $row);

        return redirect()->route('t.crud.index', $resource)->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(string $resource, int $id)
    {
        $cfg = $this->config($resource);
        abort_if(! empty($cfg['readonly']), 404);
        $row = $cfg['model']::findOrFail($id);
        $this->guard('delete', $resource, $row);
        $row->delete();

        return redirect()->route('t.crud.index', $resource)->with('success', 'Data diarsipkan.');
    }

    private function fieldOptions(array $cfg): array
    {
        $options = [];
        foreach ($cfg['sections'] ?? [] as $section) {
            foreach ($section['fields'] as $field) {
                if (isset($field['options'])) {
                    $options[$field['name']] = is_callable($field['options']) ? ($field['options'])() : $field['options'];
                }
            }
        }
        foreach ($cfg['items']['fields'] ?? [] as $field) {
            if (isset($field['options'])) {
                $options['items.'.$field['name']] = is_callable($field['options']) ? ($field['options'])() : $field['options'];
            }
        }

        return $options;
    }

    private function allFields(array $cfg): array
    {
        $fields = [];
        foreach ($cfg['sections'] ?? [] as $section) {
            foreach ($section['fields'] as $field) {
                $fields[$field['name']] = $field;
            }
        }

        return $fields;
    }

    private function prepared(Request $request, array $cfg, $row = null): array
    {
        $id = $row?->getKey() ?? 'NULL';

        foreach ($this->allFields($cfg) as $name => $field) {
            if (($field['type'] ?? '') === 'switch') {
                $request->merge([$name => $request->boolean($name)]);
            }
            if ($request->has($name) && $request->get($name) === '' && str_contains($field['rules'] ?? '', 'nullable')) {
                $request->merge([$name => null]);
            }
        }

        foreach ($cfg['normalize_url'] ?? [] as $name) {
            if ($request->filled($name) && ! preg_match('#^https?://#i', $request->get($name))) {
                $request->merge([$name => 'https://'.$request->get($name)]);
            }
        }

        $rules = [];
        foreach ($this->allFields($cfg) as $name => $field) {
            if (empty($field['rules'])) {
                continue;
            }
            $rules[$name] = str_replace('{id}', (string) $id, $field['rules']);
        }

        if (! empty($cfg['items'])) {
            $rules['items'] = 'nullable|array';
            foreach ($cfg['items']['fields'] as $field) {
                $rules['items.*.'.$field['name']] = str_replace('{id}', (string) $id, $field['rules'] ?? 'nullable');
            }
        }

        $data = $request->validate($rules);
        $virtual = [];

        foreach ($cfg['hash'] ?? [] as $name) {
            if (! empty($data[$name])) {
                $data[$name] = Hash::make($data[$name]);
            } else {
                unset($data[$name]);
            }
        }

        foreach ($this->allFields($cfg) as $name => $field) {
            if (! empty($field['virtual'])) {
                if (array_key_exists($name, $data)) {
                    $value = $data[$name];
                    unset($data[$name]);
                    if (! ($value === null && ! empty($field['keep_if_empty']))) {
                        $virtual[$name] = $value;
                    }
                }

                continue;
            }
            if (! empty($field['json']) && isset($data[$name]) && is_string($data[$name])) {
                $trimmed = trim($data[$name]);
                $data[$name] = $trimmed === '' ? null : json_decode($trimmed, true);
            }
            if (($field['type'] ?? '') === 'file' && $request->hasFile($name)) {
                $data[$name] = $request->file($name)->store($field['dir'] ?? 'uploads', 'public');
            }
            if (! empty($field['keep_if_empty']) && empty($data[$name]) && $row) {
                unset($data[$name]);
            }
        }

        if (! empty($cfg['slug'])) {
            $s = $cfg['slug'];
            if (empty($data[$s['field']]) && ! empty($data[$s['from']])) {
                $data[$s['field']] = Str::slug($data[$s['from']]).'-'.substr(uniqid(), -5);
            }
        }

        unset($data['items']);
        $request->attributes->set('__tabler_virtual', $virtual ?? []);

        $probe = new ($cfg['model'])();
        if (in_array('public_token', $probe->getFillable(), true) && empty($data['public_token'])) {
            $data['public_token'] = Str::random(40);
        }

        return $data;
    }

    private function syncRelations(Request $request, array $cfg, $row): void
    {
        foreach ($this->allFields($cfg) as $name => $field) {
            if (! empty($field['sync'])) {
                $row->{$field['sync']}()->sync($request->input($name, []));
            }
        }

        $virtual = $request->attributes->get('__tabler_virtual', []);
        foreach ($virtual as $name => $value) {
            $row->{$name} = $value;
        }
        if ($virtual) {
            $row->save();
        }
    }

    private function syncItems(Request $request, array $cfg, $row): void
    {
        if (empty($cfg['items'])) {
            return;
        }

        $items = $request->input('items', []);
        $itemCfg = $cfg['items'];
        $model = $itemCfg['model'];
        $fk = $itemCfg['fk'];
        $keep = [];

        foreach ($items as $item) {
            if (empty($item['description']) && empty($item['item_id'])) {
                continue;
            }
            $payload = [$fk => $row->getKey()];
            foreach ($itemCfg['fields'] as $field) {
                $name = $field['name'];
                $value = $item[$name] ?? null;
                if ($value === '') {
                    $value = null;
                }
                $payload[$name] = $value;
            }

            if (! empty($item['id'])) {
                $existing = $model::where($fk, $row->getKey())->find($item['id']);
                if ($existing) {
                    $existing->update($payload);
                    $keep[] = $existing->getKey();
                }
            } else {
                $keep[] = $model::create($payload)->getKey();
            }
        }

        $model::where($fk, $row->getKey())->whereNotIn('id', $keep ?: [0])->delete();
    }
}
