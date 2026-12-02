<?php

namespace App\Filament\Admin\Actions;

use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Services\CsvImportService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class ImportLeadsAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'importCsv';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label('Import CSV')
            ->icon('tabler-upload')
            ->color('gray')
            ->modalDescription('Upload CSV with columns: name, email, phone, company, source, status, assigned_to_email')
            ->form([
                FileUpload::make('csv')
                    ->disk('local')
                    ->directory('imports/leads')
                    ->required()
                    ->acceptedFileTypes(['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel']),
            ])
            ->action(function (array $data) {
                $path = storage_path('app/private/' . $data['csv']);
                if (! file_exists($path)) {
                    $path = storage_path('app/' . $data['csv']);
                }

                if (! file_exists($path)) {
                    Notification::make()->title('CSV file not found')->danger()->send();

                    return;
                }

                $service = app(CsvImportService::class);
                $parsed = $service->parse($path);

                if (empty($parsed['header']) || empty($parsed['rows'])) {
                    Notification::make()->title('CSV is empty or invalid')->warning()->send();

                    return;
                }

                [$validRows, $errors] = $service->validateRows($parsed['rows'], [
                    'name' => ['required', 'string', 'max:255'],
                    'email' => ['required', 'email', 'max:255'],
                ]);

                $defaultStatus = LeadStatus::orderBy('order')->value('id');

                // Preload lookup maps in a handful of queries instead of N+1 per row.
                $wantedEmails = collect($validRows)
                    ->map(fn ($r) => strtolower(trim((string) ($r['email'] ?? ''))))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $existingEmails = $wantedEmails
                    ? Lead::whereIn('email', $wantedEmails)->pluck('email')->map(fn ($e) => strtolower((string) $e))->flip()->all()
                    : [];

                $wantedUsers = collect($validRows)
                    ->map(fn ($r) => strtolower(trim((string) ($r['assigned_to_email'] ?? ''))))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $userMap = $wantedUsers
                    ? \App\Models\User::whereIn('email', $wantedUsers)->pluck('id', 'email')->mapWithKeys(fn ($id, $email) => [strtolower((string) $email) => $id])->all()
                    : [];

                $wantedStatuses = collect($validRows)
                    ->map(fn ($r) => trim((string) ($r['status'] ?? '')))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $statusMap = $wantedStatuses
                    ? LeadStatus::whereIn('name', $wantedStatuses)->pluck('id', 'name')->all()
                    : [];

                $wantedSources = collect($validRows)
                    ->map(fn ($r) => trim((string) ($r['source'] ?? '')))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $sourceMap = $wantedSources
                    ? LeadSource::whereIn('name', $wantedSources)->pluck('id', 'name')->all()
                    : [];

                // Create any missing sources up-front in bulk.
                $missingSources = array_diff($wantedSources, array_keys($sourceMap));
                foreach ($missingSources as $name) {
                    $sourceMap[$name] = LeadSource::firstOrCreate(['name' => $name], ['is_active' => true])->id;
                }

                $seenEmails = [];
                $result = $service->import(
                    modelClass: Lead::class,
                    rows: $validRows,
                    columnMap: [
                        'name' => 'name',
                        'company' => 'company',
                        'email' => 'email',
                        'phone' => 'phone',
                        'notes' => 'description',
                    ],
                    defaults: [
                        'lead_status_id' => $defaultStatus,
                        'last_activity_at' => now(),
                    ],
                    beforeCreate: function (array $data, array $row) use (&$seenEmails, $existingEmails, $userMap, $statusMap, $sourceMap) {
                        $emailKey = strtolower(trim((string) ($data['email'] ?? '')));

                        if (! empty($row['source']) && isset($sourceMap[trim($row['source'])])) {
                            $data['lead_source_id'] = $sourceMap[trim($row['source'])];
                        }

                        if (! empty($row['assigned_to_email'])) {
                            $userId = $userMap[strtolower(trim($row['assigned_to_email']))] ?? null;
                            if ($userId) {
                                $data['assigned_to'] = $userId;
                            }
                        }

                        if (! empty($row['status']) && isset($statusMap[trim($row['status'])])) {
                            $data['lead_status_id'] = $statusMap[trim($row['status'])];
                        }

                        if (isset($existingEmails[$emailKey]) || isset($seenEmails[$emailKey])) {
                            throw new \RuntimeException("Email {$data['email']} already exists");
                        }
                        $seenEmails[$emailKey] = true;

                        return $data;
                    },
                );

                $allErrors = array_merge($errors, $result['errors']);
                Storage::disk('local')->delete($data['csv'] ?? '');

                Notification::make()
                    ->title("Imported {$result['count']} leads")
                    ->body($allErrors ? 'Errors: ' . implode('; ', array_slice($allErrors, 0, 5)) : null)
                    ->success()
                    ->send();
            });
    }
}
