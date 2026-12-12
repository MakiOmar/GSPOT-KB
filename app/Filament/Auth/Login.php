<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public function getHeading(): string|null
    {
        $panelId = Filament::getCurrentOrDefaultPanel()?->getId();

        return $panelId === 'admin' ? 'دخول الإدارة' : 'دخول الموظفين';
    }

    protected function throwFailureValidationException(): never
    {
        $panelId = Filament::getCurrentOrDefaultPanel()?->getId();

        $message = $panelId === 'admin'
            ? 'بيانات الدخول غير صحيحة، أو هذا الحساب غير مسموح له بدخول لوحة الإدارة.'
            : 'بيانات الدخول غير صحيحة. تأكد من البريد وكلمة المرور.';

        throw ValidationException::withMessages([
            'data.email' => $message,
        ]);
    }
}
