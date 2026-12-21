<?php

namespace App\Filament\Agent\Pages;

use App\Filament\Agent\Concerns\LinksPosAccount;
use App\Models\KbArticle;
use App\Models\KbArticleFeedback;
use App\Models\KbFavorite;
use App\Models\KbRecentlyViewed;
use App\Services\KbDeepLinkService;
use App\Services\PosEscalationClient;
use App\Support\EscalationCategory;
use App\Support\KbDecisionTreeForm;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;

class ViewArticle extends Page
{
    use LinksPosAccount;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'عرض مقال';

    protected static ?string $slug = 'view-article';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.agent.pages.view-article';

    #[Url]
    public ?string $code = null;

    public ?KbArticle $article = null;

    public bool $isFavorited = false;

    public bool $hasReviewed = false;

    public ?string $treeNodeId = null;

    public ?string $treeResult = null;

    /** @var Collection<int, KbRecentlyViewed>|SupportCollection<int, KbRecentlyViewed> */
    public Collection|SupportCollection $recentlyViewed;

    /** @var array<int|string, string> */
    public array $posLocationOptions = [];

    public function mount(): void
    {
        $this->recentlyViewed = collect();
        $user = $this->currentAgent();
        if ($user) {
            app(PosEscalationClient::class)->forgetExpired($user);
        }
        $this->loadArticle();

        if ($this->article) {
            $this->recordView();
            $this->isFavorited = KbFavorite::query()
                ->where('user_id', Auth::id())
                ->where('article_id', $this->article->id)
                ->exists();
        }

        $this->recentlyViewed = KbRecentlyViewed::query()
            ->with(['article.category'])
            ->where('user_id', Auth::id())
            ->orderByDesc('viewed_at')
            ->limit(8)
            ->get();
    }

    protected function loadArticle(): void
    {
        if (blank($this->code)) {
            $this->article = null;

            return;
        }

        $this->article = KbArticle::query()
            ->with(['category', 'decisionTree'])
            ->published()
            ->where('code', $this->code)
            ->first();

        $this->hasReviewed = $this->article !== null && $this->userHasReviewed($this->article);
        $this->treeNodeId = null;
        $this->treeResult = null;
    }

    public function updatedCode(): void
    {
        $this->loadArticle();
        if ($this->article) {
            $this->recordView();
        }
    }

    protected function recordView(): void
    {
        if (! $this->article) {
            return;
        }

        KbRecentlyViewed::query()->updateOrCreate(
            [
                'user_id' => Auth::id(),
                'article_id' => $this->article->id,
            ],
            ['viewed_at' => now()],
        );
    }

    public function copyReply(): void
    {
        if (! $this->article?->approved_reply) {
            return;
        }

        $this->dispatch('copy-to-clipboard', text: $this->article->approved_reply);

        Notification::make()
            ->title('تم نسخ الرد')
            ->success()
            ->send();
    }

    public function submitFeedback(bool $helpful): void
    {
        if (! $this->article) {
            return;
        }

        // One review per agent until an admin edit clears the article's reviews.
        if ($this->userHasReviewed($this->article)) {
            $this->hasReviewed = true;

            return;
        }

        KbArticleFeedback::query()->create([
            'article_id' => $this->article->id,
            'user_id' => Auth::id(),
            'is_helpful' => $helpful,
        ]);
        $this->hasReviewed = true;

        Notification::make()
            ->title('شكراً على تقييمك')
            ->success()
            ->send();
    }

    protected function userHasReviewed(KbArticle $article): bool
    {
        return KbArticleFeedback::query()
            ->where('article_id', $article->id)
            ->where('user_id', Auth::id())
            ->exists();
    }

    public function toggleFavorite(): void
    {
        if (! $this->article) {
            return;
        }

        $favorite = KbFavorite::query()
            ->where('user_id', Auth::id())
            ->where('article_id', $this->article->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $this->isFavorited = false;
            Notification::make()->title('أُزيل من المفضلة')->success()->send();

            return;
        }

        KbFavorite::query()->create([
            'user_id' => Auth::id(),
            'article_id' => $this->article->id,
        ]);
        $this->isFavorited = true;
        Notification::make()->title('أُضيف إلى المفضلة')->success()->send();
    }

    public function chooseTreeOption(string $nextId): void
    {
        $node = $this->findTreeNode($nextId);

        if (! $node) {
            return;
        }

        if (! empty($node['result'])) {
            $this->treeResult = (string) $node['result'];
            $this->treeNodeId = null;

            return;
        }

        $this->treeNodeId = $nextId;
        $this->treeResult = null;
    }

    public function resetTree(): void
    {
        $this->treeNodeId = null;
        $this->treeResult = null;
    }

    /**
     * A null node id means the first step, whatever its id.
     *
     * @return array<string, mixed>|null
     */
    public function currentTreeNode(): ?array
    {
        if ($this->treeResult !== null) {
            return null;
        }

        if ($this->treeNodeId === null) {
            return $this->treeNodesList()[0] ?? null;
        }

        return $this->findTreeNode($this->treeNodeId);
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function treeNodesList(): array
    {
        return KbDecisionTreeForm::storedNodes($this->article?->decisionTree?->nodes);
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function findTreeNode(string $id): ?array
    {
        foreach ($this->treeNodesList() as $node) {
            if (($node['id'] ?? null) === $id) {
                return $node;
            }
        }

        return null;
    }

    public function canShowCrmEscalate(): bool
    {
        return $this->article !== null && $this->posApiConfigured();
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->linkPosAction(),
        ];
    }

    public function escalateCrmAction(): Action
    {
        return Action::make('escalateCrm')
            ->label('تصعيد CRM')
            ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
            ->visible(fn (): bool => $this->canShowCrmEscalate())
            ->modalHeading('تصعيد إلى CRM')
            ->modalSubmitActionLabel(fn (): string => $this->hasLinkedPos() ? 'إرسال التصعيد' : 'ربط POS')
            ->schema(fn (): array => $this->hasLinkedPos() ? $this->escalateFormSchema() : $this->linkPosFormSchema())
            ->action(function (array $data): void {
                if (! $this->hasLinkedPos()) {
                    $this->submitPosLink($data);
                    if ($this->hasLinkedPos()) {
                        $this->mountAction('escalateCrm');
                    }

                    return;
                }

                $this->submitEscalation($data);
            });
    }

    /**
     * @return list<\Filament\Forms\Components\Field>
     */
    protected function linkPosFormSchema(): array
    {
        return [
            TextInput::make('username')->label('اسم مستخدم POS')->required(),
            TextInput::make('password')->label('كلمة مرور POS')->password()->revealable()->required(),
            TextInput::make('totp_code')->label('كود Google Authenticator')->maxLength(12),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function submitPosLink(array $data): void
    {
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
            Notification::make()->title($e->getMessage())->danger()->send();

            return;
        }

        Notification::make()->title('تم ربط حساب POS')->success()->send();
    }

    /**
     * @return list<\Filament\Forms\Components\Component|\Filament\Schemas\Components\Component>
     */
    protected function escalateFormSchema(): array
    {
        $this->loadPosLocations();
        $category = $this->articleCategory();
        $isAccounts = $category === EscalationCategory::DIGITAL_ACCOUNTS;
        $isAccounting = $category === EscalationCategory::ACCOUNTING;
        $partyLabel = $isAccounting ? 'المورد' : 'العميل';

        $fields = [
            TextInput::make('article_code')->label('كود المقال')->default($this->article?->code)->disabled()->dehydrated(),
            TextInput::make('department')->label('القسم')->default($this->article?->responsible_dept)->disabled()->dehydrated(),
            TextInput::make('category_label')->label('فئة التصعيد')->default(EscalationCategory::label($category))->disabled(),
            Select::make('contact_id')
                ->label('الهاتف')
                ->placeholder('ابحث برقم الهاتف')
                ->searchable()
                ->required()
                ->live()
                ->getSearchResultsUsing(function (string $search) use ($category): array {
                    $user = $this->currentAgent();
                    if ($user === null || trim($search) === '') {
                        return [];
                    }

                    try {
                        $rows = app(PosEscalationClient::class)->searchContactsByPhone($user, $search, $category);
                    } catch (\RuntimeException $e) {
                        Notification::make()->title($e->getMessage())->danger()->send();

                        return [];
                    }

                    $options = [];
                    foreach ($rows as $row) {
                        $options[(int) $row['id']] = (string) $row['label'];
                    }

                    return $options;
                })
                ->getOptionLabelUsing(function ($value) use ($category): ?string {
                    $user = $this->currentAgent();
                    if ($user === null || blank($value)) {
                        return null;
                    }

                    try {
                        $row = app(PosEscalationClient::class)->findContact($user, (int) $value, $category);
                    } catch (\RuntimeException) {
                        return (string) $value;
                    }

                    return $row['label'] ?? (string) $value;
                })
                ->afterStateUpdated(function ($state, Set $set) use ($category, $isAccounts): void {
                    $this->fillFieldsFromContact($set, $state, $category, $isAccounts);
                }),
            Hidden::make('phone')->required(),
            ...(! $isAccounts ? [TextInput::make('party_name')->label($partyLabel)->disabled()->dehydrated(false)] : []),
            Select::make('location_id')
                ->label('الفرع')
                ->options($this->posLocationOptions)
                ->required()
                ->native(false),
            Select::make('transaction_id')
                ->label($isAccounting ? 'فاتورة الشراء' : 'الفاتورة')
                ->searchable()
                ->required($isAccounting)
                ->getOptionLabelUsing(fn ($value): ?string => filled($value) ? (string) $value : null)
                ->getSearchResultsUsing(function (string $search, callable $get) use ($category): array {
                    $user = $this->currentAgent();
                    $contactId = (int) $get('contact_id');
                    if ($user === null || $contactId < 1) {
                        return [];
                    }

                    try {
                        $rows = app(PosEscalationClient::class)->searchInvoices($user, $contactId, $search, $category);
                    } catch (\RuntimeException $e) {
                        Notification::make()->title($e->getMessage())->danger()->send();

                        return [];
                    }

                    $options = [];
                    foreach ($rows as $row) {
                        $options[(int) $row['id']] = (string) $row['label'];
                    }

                    return $options;
                }),
        ];

        if ($isAccounts) {
            $fields[] = TextInput::make('customer_name')->label('اسم العميل')->required();
            $fields[] = TextInput::make('product')->label('اسم اللعبة / المنتج')->required();
            $fields[] = Select::make('device')->label('الجهاز')->options(['PS4' => 'PS4', 'PS5' => 'PS5'])->required()->native(false);
            $fields[] = Select::make('account_type')->label('نوع الأكونت')->options([
                'Primary' => 'Primary',
                'Secondary' => 'Secondary',
            ])->required()->native(false);
            $fields[] = Textarea::make('problem')->label('وصف المشكلة + ملاحظات لقطات الشاشة')->required()->rows(3);
            $fields[] = Textarea::make('troubleshooting')->label('خطوات استكشاف الأخطاء المنفّذة')->required()->rows(3);
            $fields[] = TextInput::make('invoice_note')->label('رقم الأوردر / الفاتورة إن وُجد');
            $fields[] = Select::make('warranty')->label('حالة الضمان')->options([
                'ساري' => 'ساري',
                'منتهي' => 'منتهي',
                'غير معروف' => 'غير معروف',
            ])->required()->native(false);
            $fields[] = Textarea::make('password_warning')
                ->label('تنبيه')
                ->default('ممنوع: طلب Password أو 2FA، أو وعد بفك حظر / استبدال قبل مراجعة Accounts.')
                ->disabled()
                ->dehydrated(false)
                ->rows(2);
        } else {
            $fields[] = Textarea::make('problem')->label('وصف المشكلة')->required()->rows(4);
        }

        return $fields;
    }

    protected function fillFieldsFromContact(Set $set, mixed $contactId, string $category, bool $isAccounts): void
    {
        $set('transaction_id', null);

        $user = $this->currentAgent();
        if ($user === null || blank($contactId)) {
            $set('phone', null);
            if ($isAccounts) {
                $set('customer_name', null);
            } else {
                $set('party_name', null);
            }

            return;
        }

        try {
            $row = app(PosEscalationClient::class)->findContact($user, (int) $contactId, $category);
        } catch (\RuntimeException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();

            return;
        }

        if ($row === null) {
            return;
        }

        $name = filled($row['party_name'] ?? null)
            ? (string) $row['party_name']
            : (filled($row['name'] ?? null) ? (string) $row['name'] : (string) ($row['label'] ?? ''));
        if ($isAccounts) {
            $set('customer_name', $name);
        } else {
            $set('party_name', $name);
        }
        if (filled($row['mobile'] ?? null)) {
            $set('phone', (string) $row['mobile']);
        }
    }

    protected function loadPosLocations(): void
    {
        $user = $this->currentAgent();
        if ($user === null || ! $user->hasValidPosToken()) {
            $this->posLocationOptions = [];

            return;
        }

        try {
            $me = app(PosEscalationClient::class)->me($user);
        } catch (\RuntimeException $e) {
            $this->posLocationOptions = [];
            Notification::make()->title($e->getMessage())->danger()->send();

            return;
        }

        $options = [];
        foreach ($me['locations'] as $location) {
            $options[(int) $location['id']] = (string) $location['name'];
        }
        $this->posLocationOptions = $options;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function submitEscalation(array $data): void
    {
        $user = $this->currentAgent();
        if ($user === null || $this->article === null) {
            return;
        }

        $category = $this->articleCategory();

        try {
            $created = app(PosEscalationClient::class)->createEscalation($user, [
                'contact_id' => (int) $data['contact_id'],
                'phone' => (string) $data['phone'],
                'location_id' => (int) $data['location_id'],
                'category' => $category,
                'description' => $this->packedDescription($data, $category),
                'transaction_id' => filled($data['transaction_id'] ?? null) ? (int) $data['transaction_id'] : null,
                'kb_article_code' => $this->article->code,
                'kb_dept' => $this->article->responsible_dept,
            ]);
        } catch (\RuntimeException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();

            return;
        }

        $url = app(PosEscalationClient::class)->ticketUrl($created['id'], $created['url']);
        Notification::make()
            ->title('تم إنشاء التصعيد '.$created['reference_no'])
            ->body($url !== '' ? $url : null)
            ->success()
            ->send();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function packedDescription(array $data, string $category): string
    {
        $lines = [
            'Knowledge base article: '.$this->article?->code,
        ];
        if (filled($this->article?->responsible_dept)) {
            $lines[] = 'Department: '.$this->article->responsible_dept;
        }

        if ($category === EscalationCategory::DIGITAL_ACCOUNTS) {
            $lines[] = 'اسم العميل: '.($data['customer_name'] ?? '');
            $lines[] = 'الهاتف: '.($data['phone'] ?? '');
            $lines[] = 'المنتج: '.($data['product'] ?? '');
            $lines[] = 'الجهاز: '.($data['device'] ?? '');
            $lines[] = 'نوع الأكونت: '.($data['account_type'] ?? '');
            $lines[] = 'المشكلة: '.($data['problem'] ?? '');
            $lines[] = 'استكشاف الأخطاء: '.($data['troubleshooting'] ?? '');
            $lines[] = 'الفاتورة: '.($data['invoice_note'] ?? ($data['transaction_id'] ?? ''));
            $lines[] = 'الضمان: '.($data['warranty'] ?? '');
        } else {
            $lines[] = 'الهاتف: '.($data['phone'] ?? '');
            $lines[] = (string) ($data['problem'] ?? '');
        }

        return implode("\n", $lines);
    }

    public function articleCategory(): string
    {
        if ($this->article === null) {
            return EscalationCategory::GENERAL;
        }

        return app(KbDeepLinkService::class)->categoryFor($this->article);
    }

    public function crmEscalateUrl(): ?string
    {
        return $this->canShowCrmEscalate() ? '#' : null;
    }

    public function accountsUrl(): ?string
    {
        return app(KbDeepLinkService::class)->accountsUrl($this->article);
    }

    public function getTitle(): string|Htmlable
    {
        return $this->article?->title ?? 'عرض مقال';
    }
}