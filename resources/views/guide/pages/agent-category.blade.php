@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن تتصفح مقالات تصنيف كامل عندما لا تعرف الكلمة المناسبة للبحث، أو عندما تريد مراجعة كل ما يخص موضوعاً واحداً.</p>
    </x-guide.block>

    <x-guide.block heading="قبل أن تبدأ">
        <ul class="list-disc space-y-1 ps-6">
            <li>افتح <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-hub') }}">الصفحة الرئيسية</a>، وانظر إلى عمود «التصنيفات».</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="الخطوات">
        <ol class="guide-steps">
            <li>
                <p>اضغط على اسم التصنيف المناسب، مثل <strong>«الألعاب الرقمية والحسابات»</strong>.</p>
            </li>
            <li>
                <p>تفتح صفحة باسم التصنيف. اقرأ العدد المكتوب أعلى القائمة، مثل «22 مقال منشور»، ثم اختر المقال من القائمة.</p>
                <x-guide.shot
                    file="agent-category.png"
                    alt="صفحة تصنيف الألعاب الرقمية والحسابات وتعرض قائمة المقالات المنشورة وكل مقال بكوده وعنوانه"
                    caption="قائمة مقالات تصنيف"
                    :marks="[[1, 72.3, 11.4], [2, 72.3, 17.4], [3, 72.3, 23.3], [4, 75, 11.6]]"
                />
                <ol class="mt-2 list-decimal space-y-1 ps-6 text-sm text-gray-700">
                    <li>اسم التصنيف.</li>
                    <li>عدد المقالات المنشورة فيه.</li>
                    <li>مقال: الكود فوق العنوان. اضغط على السطر كله.</li>
                    <li>«الرئيسية» للعودة.</li>
                </ol>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="النتيجة المتوقعة" tone="result">
        <p>تفتح صفحة المقال الذي اخترته. تابع إلى <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-article') }}">شرح صفحة المقال</a>.</p>
    </x-guide.block>

    <x-guide.block heading="أخطاء شائعة" tone="mistakes">
        <ul class="list-disc space-y-2 ps-6">
            <li>الاعتقاد أن المقال محذوف لأنه ليس في القائمة. القائمة تعرض <strong>المقالات المنشورة فقط</strong>؛ المسودات والمؤرشفة لا تظهر.</li>
            <li>قد يوجد مقال في تصنيف غير متوقع (مثلاً بعض مقالات خدمة العملاء تحت «الألعاب الرقمية والحسابات»). إن لم تجد مقالاً في تصنيفه المعتاد فاستخدم البحث.</li>
            <li>ظهور «التصنيف غير موجود أو غير نشط» يعني أن المدير أوقف التصنيف. أبلغ قائد الفريق.</li>
        </ul>
    </x-guide.block>
@endsection
