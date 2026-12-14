<?php

namespace App\Filament\Auth;

use App\Models\User;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public function getHeading(): string|null
    {
        $panelId = Filament::getCurrentOrDefaultPanel()?->getId();

        return $panelId === 'admin' ? 'دخول الإدارة' : 'دخول الموظفين';
    }

    protected function isUserAllowedToAccessPanel(Authenticatable $user): bool
    {
        if ($user instanceof User) {
            if ($user->isPendingApproval()) {
                throw ValidationException::withMessages([
                    'data.email' => 'حسابك بانتظار موافقة المسؤول. ستتمكن من الدخول بعد القبول.',
                ]);
            }

            if ($user->isRejected()) {
                throw ValidationException::withMessages([
                    'data.email' => 'تم رفض طلب التسجيل. تواصل مع المسؤول إن كنت تعتقد أن ذلك خطأ.',
                ]);
            }
        }

        return parent::isUserAllowedToAccessPanel($user);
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
