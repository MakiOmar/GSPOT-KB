<?php

namespace App\Filament\Agent\Concerns;

use App\Models\User;
use App\Services\PosEscalationClient;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

trait LinksPosAccount
{
    public function posApiConfigured(): bool
    {
        return app(PosEscalationClient::class)->configured();
    }

    public function currentAgent(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }

    public function hasLinkedPos(): bool
    {
        $user = $this->currentAgent();
        if ($user === null) {
            return false;
        }

        app(PosEscalationClient::class)->forgetExpired($user);
        $user->refresh();

        return $user->hasValidPosToken();
    }

    public function linkPosAction(): Action
    {
        return Action::make('linkPos')
            ->label('ربط POS')
            ->icon(Heroicon::OutlinedLink)
            ->visible(fn (): bool => $this->posApiConfigured() && ! $this->hasLinkedPos())
            ->modalHeading('ربط حساب POS')
            ->modalDescription('أدخل اسم مستخدم POS وكلمة المرور وكود Google Authenticator. تُحفظ صلاحية الربط لمدة محدودة.')
            ->modalSubmitActionLabel('ربط')
            ->schema([
                TextInput::make('username')
                    ->label('اسم مستخدم POS')
                    ->required(),
                TextInput::make('password')
                    ->label('كلمة مرور POS')
                    ->password()
                    ->revealable()
                    ->required(),
                TextInput::make('totp_code')
                    ->label('كود Google Authenticator')
                    ->maxLength(12),
            ])
            ->action(function (array $data): void {
                $user = $this->currentAgent();
                if ($user === null) {
                    return;
                }

                try {
                    app(PosEscalationClient::class)->link(
                        $user,
                        (string) $data['username'],
                        (string) $data['password'],
                        (string) ($data['totp_code'] ?? ''),
                    );
                } catch (\RuntimeException $e) {
                    Notification::make()
                        ->title($e->getMessage())
                        ->danger()
                        ->send();

                    return;
                }

                Notification::make()
                    ->title('تم ربط حساب POS')
                    ->success()
                    ->send();
            });
    }
}
