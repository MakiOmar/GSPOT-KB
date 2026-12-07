<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\KbDecisionTreeResource\Pages\CreateKbDecisionTree;
use App\Filament\Admin\Resources\KbDecisionTreeResource\Pages\EditKbDecisionTree;
use App\Filament\Agent\Pages\ViewArticle;
use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Models\KbDecisionTree;
use App\Models\User;
use App\Support\KbDecisionTreeForm;
use Database\Seeders\RolesAndUsersSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KbDecisionTreeFormTest extends TestCase
{
    use RefreshDatabase;

    private const SEEDED_TREE = [
        'nodes' => [
            [
                'id' => 'start',
                'question' => 'هل الشحنة خرجت مع شركة الشحن؟',
                'options' => [
                    ['label' => 'لا', 'next' => 'before'],
                    ['label' => 'نعم', 'next' => 'after'],
                ],
            ],
            ['id' => 'before', 'result' => 'الموظف يستطيع إلغاء الأوردر حتى لو تم تجهيزه.'],
            ['id' => 'after', 'result' => 'لا يتم إلغاء الأوردر؛ العميل يتابع مع شركة الشحن.'],
        ],
    ];

    public function test_seeded_tree_round_trips_through_the_form_shape(): void
    {
        $form = KbDecisionTreeForm::toForm(self::SEEDED_TREE);

        $this->assertSame(['question', 'result', 'result'], array_column($form, 'type'));
        $this->assertSame(self::SEEDED_TREE, KbDecisionTreeForm::toStorage($form));
        $this->assertSame([], KbDecisionTreeForm::errors(self::SEEDED_TREE));
    }

    public function test_errors_flag_dangling_next_step_and_question_without_answers(): void
    {
        $errors = KbDecisionTreeForm::errors(['nodes' => [
            ['id' => 'a', 'question' => 'سؤال؟', 'options' => [['label' => 'نعم', 'next' => 'deleted']]],
            ['id' => 'b', 'question' => 'سؤال آخر؟', 'options' => []],
            ['id' => 'c', 'result' => ''],
        ]]);

        $this->assertSame([
            'الخطوة 1: اختر «الخطوة التالية» للإجابة «نعم».',
            'الخطوة 2: أضف إجابة واحدة على الأقل.',
            'الخطوة 3: اكتب نص النتيجة.',
        ], $errors);

        $this->assertSame(['أضف خطوة واحدة على الأقل.'], KbDecisionTreeForm::errors(['nodes' => []]));
    }

    public function test_outline_walks_from_first_step_and_lists_unreachable_steps(): void
    {
        $tree = self::SEEDED_TREE;
        $tree['nodes'][] = ['id' => 'orphan', 'result' => 'خطوة يتيمة'];

        $outline = KbDecisionTreeForm::outline($tree);

        $this->assertSame(['question', 'answer', 'result', 'answer', 'result'], array_column($outline['lines'], 'kind'));
        $this->assertSame(['نتيجة: خطوة يتيمة'], $outline['unreachable']);
    }

    public function test_admin_creates_tree_through_the_builder_and_stores_agent_shape(): void
    {
        $article = $this->article();

        Livewire::actingAs($this->admin())
            ->test(CreateKbDecisionTree::class)
            ->fillForm([
                'article_id' => $article->id,
                'name' => 'شجرة الإلغاء',
                'is_active' => true,
            ])
            ->set('data.tree_nodes', [
                'q' => [
                    'id' => 'q1',
                    'type' => 'question',
                    'question' => 'هل الشحنة خرجت؟',
                    'options' => [
                        ['label' => 'نعم', 'next' => 'r1'],
                        ['label' => 'لا', 'next' => 'r2'],
                    ],
                ],
                'r1' => ['id' => 'r1', 'type' => 'result', 'result' => 'لا يتم الإلغاء.'],
                'r2' => ['id' => 'r2', 'type' => 'result', 'result' => 'يمكن الإلغاء.'],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $tree = KbDecisionTree::query()->sole();

        $this->assertSame(['nodes' => [
            [
                'id' => 'q1',
                'question' => 'هل الشحنة خرجت؟',
                'options' => [
                    ['label' => 'نعم', 'next' => 'r1'],
                    ['label' => 'لا', 'next' => 'r2'],
                ],
            ],
            ['id' => 'r1', 'result' => 'لا يتم الإلغاء.'],
            ['id' => 'r2', 'result' => 'يمكن الإلغاء.'],
        ]], $tree->nodes);
    }

    public function test_admin_cannot_save_an_answer_pointing_to_a_deleted_step(): void
    {
        $tree = KbDecisionTree::query()->create([
            'article_id' => $this->article()->id,
            'name' => 'شجرة',
            'nodes' => self::SEEDED_TREE,
            'is_active' => true,
        ]);

        $component = Livewire::actingAs($this->admin())
            ->test(EditKbDecisionTree::class, ['record' => $tree->getRouteKey()]);

        $steps = $component->get('data.tree_nodes');
        $afterKey = array_keys($steps)[2];
        unset($steps[$afterKey]);

        $component
            ->set('data.tree_nodes', $steps)
            ->call('save');

        $this->assertNotEmpty(array_filter(
            $component->errors()->keys(),
            fn (string $key): bool => str_ends_with($key, '.next'),
        ));

        $this->assertSame(self::SEEDED_TREE, $tree->fresh()->nodes);
    }

    public function test_agent_tree_starts_at_the_first_step_even_without_start_id(): void
    {
        $article = $this->article();
        KbDecisionTree::query()->create([
            'article_id' => $article->id,
            'name' => 'شجرة',
            'nodes' => ['nodes' => [
                ['id' => 'nfirst', 'question' => 'السؤال الأول؟', 'options' => [['label' => 'نعم', 'next' => 'start']]],
                ['id' => 'start', 'result' => 'نتيجة باسم start'],
            ]],
            'is_active' => true,
        ]);

        $agent = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();
        Filament::setCurrentPanel(Filament::getPanel('agent'));

        Livewire::actingAs($agent)
            ->withQueryParams(['code' => $article->code])
            ->test(ViewArticle::class)
            ->assertSee('السؤال الأول؟')
            ->call('chooseTreeOption', 'start')
            ->assertSet('treeResult', 'نتيجة باسم start')
            ->call('resetTree')
            ->assertSee('السؤال الأول؟');
    }

    private function admin(): User
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        return User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();
    }

    private function article(): KbArticle
    {
        $this->seed(RolesAndUsersSeeder::class);

        $category = KbCategory::query()->create([
            'slug' => 'orders',
            'name' => 'الأوردرات',
            'sort' => 1,
            'is_active' => true,
        ]);

        return KbArticle::query()->create([
            'code' => 'GS-ORD-001',
            'category_id' => $category->id,
            'title' => 'إلغاء الأوردر',
            'status' => KbArticle::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
    }
}
