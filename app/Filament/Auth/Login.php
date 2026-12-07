<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public function getHeading(): string|Htmlable|null
    {
        $panelId = Filament::getCurrentOrDefaultPanel()?->getId();

        if ($panelId === 'admin') {
            return new HtmlString('دخول الإدارة<span class="mt-1 block text-sm font-normal leading-snug text-gray-500">manager@gamesspot.local أو admin@gamesspot.local</span>');
        }

        return new HtmlString('دخول الموظفين<span class="mt-1 block text-sm font-normal leading-snug text-gray-500">agent@gamesspot.local</span><span class="block text-sm font-normal leading-snug text-gray-500">كلمة المرور: password</span>');
    }

    protected function throwFailureValidationException(): never
    {
        $panelId = Filament::getCurrentOrDefaultPanel()?->getId();

        $message = $panelId === 'admin'
            ? 'بيانات الدخول غير صحيحة، أو هذا الحساب غير مسموح له بدخول لوحة الإدارة (استخدم حساب manager/admin).'
            : 'بيانات الدخول غير صحيحة. تأكد من الإيميل وكلمة المرور (password).';

        throw ValidationException::withMessages([
            'data.email' => $message,
        ]);
    }
}
