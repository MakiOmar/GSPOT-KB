@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن تتعرف على الصفحة الرئيسية «مركز دعم المعرفة» وتعرف أين تضغط في كل موقف: بحث، مقال مهم، أو تصفح حسب التصنيف.</p>
    </x-guide.block>

    <x-guide.block heading="قبل أن تبدأ">
        <ul class="list-disc space-y-1 ps-6">
            <li>سجّلت الدخول بنجاح (<a class="text-emerald-700 underline" href="{{ route('guide.show', 'login') }}">شرح الدخول</a>).</li>
            <li>هذه الصفحة هي أول ما تراه بعد الدخول، وتعود إليها بالضغط على «الرئيسية» من القائمة الجانبية.</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="الخطوات">
        <ol class="guide-steps">
            <li>
                <p>انظر إلى الصفحة وتعرّف على أجزائها كما في الصورة:</p>
                <x-guide.shot
                    file="agent-hub.png"
                    alt="الصفحة الرئيسية لمركز دعم المعرفة وفيها صندوق البحث وقسم يجب قراءته والمقالات المميزة وقائمة التصنيفات"
                    caption="الصفحة الرئيسية للموظف"
                    :marks="[[1, 70.7, 22.8], [2, 3.75, 22.2], [3, 72.3, 30.2], [4, 72.3, 45.2], [5, 25.2, 45.2], [6, 74.8, 16]]"
                />
            </li>
            <li><p><strong>العلامة 1: صندوق البحث.</strong> اكتب فيه كود المقال أو عنوانه أو وصف المشكلة بكلمات العميل.</p></li>
            <li><p><strong>العلامة 2: زر «بحث».</strong> أو اضغط <code>Enter</code> من الكيبورد.</p></li>
            <li><p><strong>العلامة 3: «يجب قراءته (تدريب)».</strong> مقالات يطلب المدير من كل موظف أن يقرأها. اقرأها في أول أيامك قبل أي شيء آخر.</p></li>
            <li><p><strong>العلامة 4: «مقالات مميزة».</strong> مقالات مهمة ومتكررة. عند كتابة بحث تتحول هذه القائمة إلى «نتائج البحث».</p></li>
            <li><p><strong>العلامة 5: «التصنيفات».</strong> عشرة أقسام، اضغط على أي قسم لترى مقالاته. <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-category') }}">اقرأ شرح التصنيفات</a>. إن كان لديك مقالات في المفضلة يظهر فوق التصنيفات مربع <strong>«مفضلتي»</strong> بآخر خمسة منها.</p></li>
            <li><p><strong>العلامة 6: القائمة الجانبية.</strong> فيها «الرئيسية» و«المساعد الذكي» و«المفضلة»، وبند «دليل الاستخدام» (أسفلها) يفتح هذا الدليل في تبويب جديد. <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-ai') }}">اقرأ شرح المساعد الذكي</a>، و<a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-feedback') }}">شرح المفضلة</a>.</p></li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="النتيجة المتوقعة" tone="result">
        <p>تعرف الآن أن البحث هو أسرع طريق للإجابة، وأن التصنيفات للتصفح عندما لا تعرف الكلمة المناسبة.</p>
    </x-guide.block>

    <x-guide.block heading="أخطاء شائعة" tone="mistakes">
        <ul class="list-disc space-y-2 ps-6">
            <li>تجاهل قسم «يجب قراءته». هذه مقالات يُسأل عنها الموظفون كثيراً.</li>
            <li>التصفح اليدوي لكل التصنيفات بدل البحث. ابدأ دائماً بالبحث.</li>
        </ul>
    </x-guide.block>
@endsection
