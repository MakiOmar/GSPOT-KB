<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * Password is already hashed in the form dehydrator; the model cast must
     * not hash it again when the field was left blank (dehydrated = false).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! array_key_exists('password', $data) || blank($data['password'])) {
            unset($data['password']);
        }

        $status = $data['approval_status'] ?? $this->record->approval_status;

        if ($status === User::APPROVAL_APPROVED) {
            $data['approved_at'] = $this->record->approved_at ?? now();
            $data['approved_by'] = $this->record->approved_by ?? auth()->id();
        } elseif ($status === User::APPROVAL_PENDING) {
            $data['approved_at'] = null;
            $data['approved_by'] = null;
        } else {
            $data['approved_at'] = null;
        }

        return $data;
    }
}
