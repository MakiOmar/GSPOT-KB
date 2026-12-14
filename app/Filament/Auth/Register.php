<?php

namespace App\Filament\Auth;

use App\Models\User;
use App\Services\AgentRegistrationNotifier;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Events\Registered;
use Filament\Auth\Http\Responses\Contracts\RegistrationResponse;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Password;
use SensitiveParameter;

class Register extends BaseRegister
{
    public function getHeading(): string|null
    {
        return 'تسجيل موظف جديد';
    }

    public function register(): ?RegistrationResponse
    {
        try {
            $this->rateLimit(2);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        if ($this->isRegisterRateLimited($this->data['email'] ?? '')) {
            return null;
        }

        $user = $this->wrapInDatabaseTransaction(function (): Model {
            $this->callHook('beforeValidate');

            $data = $this->form->getState();

            $this->callHook('afterValidate');

            $data = $this->mutateFormDataBeforeRegister($data);

            $this->callHook('beforeRegister');

            $user = $this->handleRegistration($data);

            $this->form->model($user)->saveRelationships();

            $this->callHook('afterRegister');

            return $user;
        });

        event(new Registered($user));

        if ($user instanceof User) {
            app(AgentRegistrationNotifier::class)->notifyAdmins($user);
        }

        Notification::make()
            ->title('تم إرسال طلب التسجيل')
            ->body('حسابك بانتظار موافقة المسؤول. ستتمكن من الدخول بعد القبول.')
            ->success()
            ->send();

        $this->redirect(Filament::getLoginUrl());

        return null;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeRegister(#[SensitiveParameter] array $data): array
    {
        $data['approval_status'] = User::APPROVAL_PENDING;
        $data['approved_at'] = null;
        $data['approved_by'] = null;

        return $data;
    }

    protected function getPasswordFormComponent(): Component
    {
        // Rely on the User model's `hashed` cast — do not Hash::make here.
        return TextInput::make('password')
            ->label(__('filament-panels::auth/pages/register.form.password.label'))
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->required()
            ->rule(Password::default())
            ->showAllValidationMessages()
            ->dehydrateStateUsing(fn (#[SensitiveParameter] $state) => $state)
            ->same('passwordConfirmation')
            ->validationAttribute(__('filament-panels::auth/pages/register.form.password.validation_attribute'));
    }
}
