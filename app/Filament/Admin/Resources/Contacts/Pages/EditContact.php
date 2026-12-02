<?php

namespace App\Filament\Admin\Resources\Contacts\Pages;

use App\Filament\Admin\Resources\Contacts\ContactResource;
use App\Mail\PortalInvitation;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EditContact extends EditRecord
{
    protected static string $resource = ContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendInvitation')
                ->label('Send Portal Invitation')
                ->icon('tabler-send')
                ->color('success')
                ->visible(fn () => filled($this->record->email))
                ->requiresConfirmation()
                ->modalDescription(fn () => "Kirim link invitation portal ke {$this->record->email}. Link berlaku 48 jam.")
                ->action(function () {
                    $token = Str::random(40);
                    $expiresAt = now()->addHours(48);
                    $this->record->update([
                        'invitation_token' => $token,
                        'invitation_expires_at' => $expiresAt,
                        'portal_access' => true,
                    ]);

                    $url = route('portal.accept.show', $token, absolute: true);

                    try {
                        Mail::to($this->record->email)->send(
                            new PortalInvitation($this->record->fresh(), $url, $expiresAt)
                        );

                        Notification::make()
                            ->title('Invitation sent')
                            ->body("Link invitation terkirim ke {$this->record->email}, berlaku 48 jam.")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        logger()->warning('Portal invitation mail failed, showing manual link', [
                            'contact_id' => $this->record->id,
                            'email' => $this->record->email,
                            'error' => $e->getMessage(),
                        ]);

                        Notification::make()
                            ->title('Email gagal — gunakan link manual')
                            ->body("Mail provider error ({$e->getMessage()}). Share link manual (berlaku 48 jam):\n{$url}")
                            ->warning()
                            ->persistent()
                            ->send();
                    }
                }),

            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
