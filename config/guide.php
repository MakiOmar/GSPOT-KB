<?php

/*
|--------------------------------------------------------------------------
| Staff guide (/guide) page registry
|--------------------------------------------------------------------------
| Order here is the reading order (previous/next buttons). Each slug maps to
| resources/views/guide/pages/{slug}.blade.php. Keep `updated` current when a
| page or its screenshots change (see docs/GUIDE_MAINTENANCE.md).
*/

return [
    'default' => 'start',

    'groups' => [
        'start' => 'ابدأ هنا',
        'agent' => 'أنا موظف دعم',
        'manager' => 'أنا مدير / قائد فريق',
        'reference' => 'مراجع',
    ],

    'audiences' => [
        'all' => 'كل الموظفين',
        'agent' => 'موظف الدعم',
        'manager' => 'مدير / قائد',
        'dev' => 'مطوّر',
    ],

    'pages' => [
        'start' => [
            'group' => 'start',
            'title' => 'ابدأ من هنا: يومك الأول',
            'summary' => 'عشر دقائق تكفيك لتفهم قاعدة المعرفة وتجرب أول بحث وأول رد.',
            'audience' => 'all',
            'updated' => '2026-12-06',
        ],
        'intro' => [
            'group' => 'start',
            'title' => 'ما هي قاعدة المعرفة؟',
            'summary' => 'لماذا نستخدمها، ومن يفتح ماذا، وأين أجد كل لوحة.',
            'audience' => 'all',
            'updated' => '2026-12-06',
        ],
        'login' => [
            'group' => 'start',
            'title' => 'تسجيل الدخول',
            'summary' => 'كيف تسجّل كموظف أو تفتح النظام لأول مرة وتتأكد أنك في اللوحة الصحيحة.',
            'audience' => 'all',
            'updated' => '2026-12-14',
        ],
        'agent-hub' => [
            'group' => 'agent',
            'title' => 'الصفحة الرئيسية للموظف',
            'summary' => 'صندوق البحث والتصنيفات ومقالات «يجب قراءته».',
            'audience' => 'agent',
            'updated' => '2026-12-07',
        ],
        'agent-search' => [
            'group' => 'agent',
            'title' => 'البحث عن حل لمشكلة عميل',
            'summary' => 'كيف تكتب كلمات البحث، وماذا تفعل لو لم تظهر نتائج.',
            'audience' => 'agent',
            'updated' => '2026-12-06',
        ],
        'agent-category' => [
            'group' => 'agent',
            'title' => 'تصفح التصنيفات',
            'summary' => 'طريقة بديلة للوصول للمقال عندما لا تعرف كلمة البحث.',
            'audience' => 'agent',
            'updated' => '2026-12-06',
        ],
        'agent-article' => [
            'group' => 'agent',
            'title' => 'قراءة المقال ونسخ الرد المعتمد',
            'summary' => 'ترتيب المقال، زر نسخ الرد، الخطوات، والملاحظات الداخلية.',
            'audience' => 'agent',
            'updated' => '2026-12-06',
        ],
        'agent-decision-tree' => [
            'group' => 'agent',
            'title' => 'شجرة القرار',
            'summary' => 'أسئلة بسيطة توصلك للإجراء الصحيح خطوة بخطوة.',
            'audience' => 'agent',
            'updated' => '2026-12-06',
        ],
        'agent-escalation' => [
            'group' => 'agent',
            'title' => 'التصعيد لقسم آخر',
            'summary' => 'متى تصعّد، وماذا تجهز قبل الإرسال لقسم Accounts أو CRM.',
            'audience' => 'agent',
            'updated' => '2026-12-06',
        ],
        'agent-feedback' => [
            'group' => 'agent',
            'title' => 'التقييم والمفضلة والمشاهدات',
            'summary' => 'قيّم المقال، احفظ مقالاتك المهمة، وارجع لما شاهدته مؤخراً.',
            'audience' => 'agent',
            'updated' => '2026-12-07',
        ],
        'agent-ai' => [
            'group' => 'agent',
            'title' => 'المساعد الذكي',
            'summary' => 'اسأل بلغتك العادية، وتحقق دائماً من المقال المرفق بالإجابة.',
            'audience' => 'agent',
            'updated' => '2026-12-06',
        ],
        'admin-overview' => [
            'group' => 'manager',
            'title' => 'لوحة الإدارة: نظرة عامة',
            'summary' => 'الدخول، القائمة الجانبية، ومن يستطيع فعل ماذا.',
            'audience' => 'manager',
            'updated' => '2026-12-12',
        ],
        'admin-articles' => [
            'group' => 'manager',
            'title' => 'إضافة مقال وتعديله واعتماده',
            'summary' => 'دورة المقال من المسودة حتى النشر ومعنى كل حقل.',
            'audience' => 'manager',
            'updated' => '2026-12-07',
        ],
        'admin-structure' => [
            'group' => 'manager',
            'title' => 'التصنيفات والمرادفات والقوالب وأشجار القرار',
            'summary' => 'الأدوات التي تجعل البحث أذكى والرد أسرع.',
            'audience' => 'manager',
            'updated' => '2026-12-07',
        ],
        'admin-analytics' => [
            'group' => 'manager',
            'title' => 'التقارير: ماذا يبحث الموظفون ولا يجدونه؟',
            'summary' => 'لوحة المؤشرات، سجل البحث، وتقييم المقالات.',
            'audience' => 'manager',
            'updated' => '2026-12-07',
        ],
        'admin-users' => [
            'group' => 'manager',
            'title' => 'إدارة المستخدمين والأدوار',
            'summary' => 'قبول طلبات التسجيل، إضافة موظفين ومديرين، تغيير الدور أو كلمة المرور (لمسؤول النظام فقط).',
            'audience' => 'manager',
            'updated' => '2026-12-14',
        ],
        'flow' => [
            'group' => 'reference',
            'title' => 'رحلة العمل الكاملة',
            'summary' => 'من اتصال العميل حتى تحسين المقال، في صورة واحدة.',
            'audience' => 'all',
            'updated' => '2026-12-06',
        ],
        'cheat-agent' => [
            'group' => 'reference',
            'title' => 'ورقة سريعة للموظف',
            'summary' => 'صفحة واحدة قابلة للطباعة بأهم ما تحتاجه أثناء المكالمة.',
            'audience' => 'agent',
            'updated' => '2026-12-06',
        ],
        'cheat-manager' => [
            'group' => 'reference',
            'title' => 'ورقة سريعة للمدير والقائد',
            'summary' => 'صفحة واحدة قابلة للطباعة لمراجعة المحتوى والتقارير.',
            'audience' => 'manager',
            'updated' => '2026-12-06',
        ],
        'glossary' => [
            'group' => 'reference',
            'title' => 'قاموس المصطلحات',
            'summary' => 'معنى الكلمات التي ستسمعها يومياً: Primary وSecondary وغيرها.',
            'audience' => 'all',
            'updated' => '2026-12-06',
        ],
        'faq' => [
            'group' => 'reference',
            'title' => 'أسئلة شائعة وحل المشاكل',
            'summary' => 'الصفحة بيضاء؟ لا نتائج؟ لا أستطيع فتح لوحة الإدارة؟',
            'audience' => 'all',
            'updated' => '2026-12-07',
        ],
        'developers' => [
            'group' => 'reference',
            'title' => 'للمطورين: الـ API والربط مع SupportChat',
            'summary' => 'نقاط النهاية، المصادقة، وشكل الاستجابة.',
            'audience' => 'dev',
            'updated' => '2026-12-06',
        ],
    ],
];
