<?php

namespace App\Filament\Admin\Resources\Providers\Tables;

use App\Adapters\Llm\LlmAdapterFactory;
use App\Models\Provider;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProvidersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('type')
                    ->searchable(),
                TextColumn::make('api_format')
                    ->searchable(),
                TextColumn::make('base_url')
                    ->searchable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('priority')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_by')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('testFetchModels')
                    ->label('Test & Fetch Models')
                    ->icon('tabler-refresh')
                    ->color('info')
                    ->visible(fn (Provider $record) => $record->type === 'llm')
                    ->requiresConfirmation()
                    ->modalDescription('Test koneksi ke provider ini dan fetch daftar model yang tersedia. Daftar model akan disimpan ke extra_config[models].')
                    ->action(function (Provider $record) {
                        try {
                            $models = LlmAdapterFactory::for($record)->listModels();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Connection failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();

                            return;
                        }

                        if ($models === []) {
                            Notification::make()
                                ->title('Terhubung, tapi tidak ada model')
                                ->body('Koneksi berhasil namun provider tidak mengembalikan daftar model (atau format ini tidak mendukung /v1/models). Cek base_url & API key.')
                                ->warning()
                                ->send();

                            return;
                        }

                        $config = $record->extra_config ?? [];
                        $config['models'] = $models;
                        if (empty($config['default_model'])) {
                            $config['default_model'] = $models[0];
                        }
                        $record->update(['extra_config' => $config]);

                        Notification::make()
                            ->title('Models fetched')
                            ->body(count($models) . ' model ditemukan: ' . implode(', ', array_slice($models, 0, 5)) . (count($models) > 5 ? '…' : ''))
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
