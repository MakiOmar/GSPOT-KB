<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|\UnitEnum|null $navigationGroup = 'النظام';

    protected static ?string $navigationLabel = 'المستخدمون';

    protected static ?string $modelLabel = 'مستخدم';

    protected static ?string $pluralModelLabel = 'المستخدمون';

    protected static ?int $navigationSort = 90;

    public static function canViewAny(): bool
    {
        return auth()->user()?->canManageUsers() ?? false;
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canDelete(Model $record): bool
    {
        $actor = auth()->user();

        if (! $actor?->canManageUsers()) {
            return false;
        }

        // Never delete your own account from the UI.
        if ($record instanceof User && $record->is($actor)) {
            return false;
        }

        return true;
    }

    public static function getNavigationBadge(): ?string
    {
        if (! static::canViewAny()) {
            return null;
        }

        $count = User::query()->pendingApproval()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('الاسم')
                ->required()
                ->maxLength(255),
            TextInput::make('email')
                ->label('البريد')
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),
            TextInput::make('password')
                ->label('كلمة المرور')
                ->password()
                ->revealable()
                ->rule(Password::defaults())
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->required(fn (string $operation): bool => $operation === 'create')
                ->helperText(fn (string $operation): ?string => $operation === 'edit'
                    ? 'اتركه فارغاً للإبقاء على كلمة المرور الحالية.'
                    : null),
            Select::make('roles')
                ->label('الدور')
                ->relationship('roles', 'name')
                ->getOptionLabelFromRecordUsing(
                    fn (Model $record): string => User::roleLabels()[$record->getAttribute('name')] ?? (string) $record->getAttribute('name')
                )
                ->multiple()
                ->maxItems(1)
                ->required()
                ->preload()
                ->native(false),
            Select::make('approval_status')
                ->label('حالة التسجيل')
                ->options(User::approvalStatusLabels())
                ->required()
                ->native(false)
                ->default(User::APPROVAL_APPROVED)
                ->helperText('طلبات التسجيل الذاتي تبدأ بحالة «بانتظار الموافقة» حتى يقبلها المسؤول.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('البريد')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label('الدور')
                    ->badge()
                    ->formatStateUsing(
                        fn (?string $state): string => User::roleLabels()[$state] ?? (string) $state
                    )
                    ->placeholder('—'),
                TextColumn::make('approval_status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(
                        fn (?string $state): string => User::approvalStatusLabels()[$state] ?? (string) $state
                    )
                    ->color(fn (?string $state): string => match ($state) {
                        User::APPROVAL_PENDING => 'warning',
                        User::APPROVAL_APPROVED => 'success',
                        User::APPROVAL_REJECTED => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('أُنشئ')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('roles')
                    ->label('الدور')
                    ->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(
                        fn (Model $record): string => User::roleLabels()[$record->getAttribute('name')] ?? (string) $record->getAttribute('name')
                    )
                    ->preload(),
                SelectFilter::make('approval_status')
                    ->label('الحالة')
                    ->options(User::approvalStatusLabels()),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('قبول')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('قبول طلب التسجيل')
                    ->modalDescription('سيُمنح دور موظف ويستطيع الدخول إلى قاعدة المعرفة.')
                    ->visible(fn (User $record): bool => $record->isPendingApproval() || $record->isRejected())
                    ->action(function (User $record): void {
                        /** @var User $actor */
                        $actor = auth()->user();
                        $record->approve($actor);

                        Notification::make()
                            ->title('تم قبول المستخدم')
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('رفض')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('رفض طلب التسجيل')
                    ->modalDescription('لن يستطيع هذا الحساب الدخول حتى يُقبل لاحقاً.')
                    ->visible(fn (User $record): bool => $record->isPendingApproval())
                    ->action(function (User $record): void {
                        /** @var User $actor */
                        $actor = auth()->user();
                        $record->reject($actor);

                        Notification::make()
                            ->title('تم رفض الطلب')
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('roles');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
