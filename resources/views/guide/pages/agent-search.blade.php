@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن تصل إلى المقال الصحيح في أقل من نصف دقيقة، بدءاً من كلمات العميل نفسها.</p>
    </x-guide.block>

    <x-guide.block heading="قبل أن تبدأ">
        <ul class="list-disc space-y-1 ps-6">
            <li>أنت في <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-hub') }}">الصفحة الرئيسية</a>.</li>
            <li>مثالنا: العميل قال «اللعبة مقفولة على PS5».</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="الخطوات">
        <ol class="guide-steps">
            <li>
                <p>اضغط داخل صندوق البحث واكتب كلمات العميل كما سمعتها: <code>اللعبة مقفولة</code> (العلامة 1).</p>
            </li>
            <li>
                <p>اضغط زر <strong>«بحث»</strong> أو <code>Enter</code>. العنوان الذي تحت صندوق البحث يتحول إلى <strong>«نتائج البحث»</strong> (العلامة 2).</p>
                <x-guide.shot
                    file="agent-search.png"
                    alt="نتائج البحث عن اللعبة مقفولة وتظهر في أولها مقالات الألعاب الرقمية"
                    caption="نتائج البحث عن «اللعبة مقفولة»"
                    :marks="[[1, 70.7, 22.8], [2, 72.3, 30.2]]"
                    :frames="[[26.1, 32.8, 45.2, 22.8]]"
                />
            </li>
            <li>
                <p>اقرأ العنوان وكود المقال والتصنيف في أول نتيجتين (داخل الإطار الأخضر). كل نتيجة تعرض الكود (مثل <code>GS-DIG-004</code>) وعنوان المقال واسم التصنيف.</p>
            </li>
            <li>
                <p>اضغط على النتيجة الأنسب لفتح المقال. ثم تابع إلى <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-article') }}">شرح صفحة المقال</a>.</p>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="ماذا يبحث النظام؟">
        <ul class="list-disc space-y-1 ps-6">
            <li>كود المقال، العنوان، الوصف، الأعراض، والرد المعتمد.</li>
            <li>كل كلمة مكونة من 3 أحرف فأكثر داخل جملتك تُبحث على حدة، فلا تقلق من طول الجملة.</li>
            <li>النظام يعرف مرادفات يضيفها المدير؛ فمثلاً كلمة بالعامية قد تجد مقالاً مكتوباً بالفصحى.</li>
            <li>يعرض كحد أقصى 50 نتيجة، ويقدّم المقالات المميزة أولاً.</li>
        </ul>
        <x-guide.note type="tip">
            <p>عندما تعرف الكود مسبقاً (مثل <code>GS-DIG-004</code>) اكتبه مباشرة، فيظهر المقال في أول النتائج.</p>
        </x-guide.note>
    </x-guide.block>

    <x-guide.block heading="النتيجة المتوقعة" tone="result">
        <p>قائمة مقالات مرتبة، وأول نتيجة غالباً هي الأقرب لمشكلة العميل.</p>
    </x-guide.block>

    <x-guide.block heading="أخطاء شائعة" tone="mistakes">
        <ul class="list-disc space-y-3 ps-6">
            <li>
                <p><strong>ظهرت رسالة «لا توجد نتائج».</strong> جرّب كلمة أبسط أو أقصر (مثل «قفل» بدلاً من الجملة كاملة)، أو راجع الإملاء، أو جرّب اسم اللعبة أو الجهاز. إن لم تجد شيئاً فتصفح <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-category') }}">التصنيفات</a> أو اسأل <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-ai') }}">المساعد الذكي</a>.</p>
            </li>
            <li>
                <p><strong>كتابة جملة العميل كاملة بكل التفاصيل.</strong> اختصرها في كلمتين أو ثلاث تعبّر عن المشكلة.</p>
            </li>
        </ul>
        <x-guide.note type="tip">
            <p>كل بحث تكتبه يُسجَّل في النظام، حتى لو لم تجد نتيجة. المدير يستخدم هذا السجل ليضيف المقالات الناقصة. فلا تتردد في البحث، وأبلغ قائدك إن لم تجد شيئاً مهماً.</p>
        </x-guide.note>
    </x-guide.block>
@endsection
