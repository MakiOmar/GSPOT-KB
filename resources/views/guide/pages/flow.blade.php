@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن ترى الصورة الكاملة: كيف يتحول المحتوى من فكرة عند المدير إلى رد جاهز في يد الموظف، ثم كيف يعود تقييم الموظف ليحسّن المحتوى. هذه حلقة مستمرة.</p>
    </x-guide.block>

    <x-guide.block heading="الرحلة في صورة واحدة">
        <p class="text-sm text-gray-600">اتجاه القراءة من اليمين إلى اليسار، والأسهم تشير للخطوة التالية.</p>

        <div class="space-y-6">
            <div class="rounded-2xl border border-sky-300 bg-sky-50 p-4">
                <p class="mb-3 font-bold text-sky-900">① المدير يبني المحتوى</p>
                <div class="flex flex-col items-stretch gap-2 md:flex-row md:items-center">
                    <div class="flex-1 rounded-xl bg-white p-3 text-center text-sm shadow-sm ring-1 ring-sky-200">
                        <p class="font-semibold">يكتب مقالاً</p>
                        <p class="text-xs text-gray-500">حالة: مسودة</p>
                    </div>
                    <span class="text-center text-2xl text-sky-500" aria-hidden="true">←</span>
                    <div class="flex-1 rounded-xl bg-white p-3 text-center text-sm shadow-sm ring-1 ring-sky-200">
                        <p class="font-semibold">يراجعه</p>
                        <p class="text-xs text-gray-500">حالة: بانتظار الاعتماد</p>
                    </div>
                    <span class="text-center text-2xl text-sky-500" aria-hidden="true">←</span>
                    <div class="flex-1 rounded-xl bg-white p-3 text-center text-sm shadow-sm ring-1 ring-sky-200">
                        <p class="font-semibold">يعتمد وينشر</p>
                        <p class="text-xs text-gray-500">حالة: منشور</p>
                    </div>
                </div>
                <p class="mt-3 text-sm text-gray-700">المدير يضيف أيضاً مرادفات وأشجار قرار تجعل المقال أسهل في الوصول. <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-articles') }}">التفاصيل</a>.</p>
            </div>

            <p class="text-center text-3xl text-gray-400" aria-hidden="true">↓</p>

            <div class="rounded-2xl border border-emerald-300 bg-emerald-50 p-4">
                <p class="mb-3 font-bold text-emerald-900">② الموظف يخدم العميل</p>
                <div class="grid gap-2 md:grid-cols-3 lg:grid-cols-6">
                    @foreach ([
                        ['يبحث', 'بكلمات العميل', 'agent-search'],
                        ['يفتح المقال', 'ويقرأ الرد والخطوات', 'agent-article'],
                        ['ينسخ الرد', 'ويرسله للعميل', 'agent-article'],
                        ['ينفذ الخطوات', 'أو شجرة القرار', 'agent-decision-tree'],
                        ['يصعّد', 'إن لم تُحل المشكلة', 'agent-escalation'],
                        ['يقيّم', 'مفيد أو غير مفيد', 'agent-feedback'],
                    ] as $i => $s)
                        <a href="{{ route('guide.show', $s[2]) }}" class="rounded-xl bg-white p-3 text-center text-sm shadow-sm ring-1 ring-emerald-200 hover:ring-emerald-500">
                            <span class="mb-1 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-xs text-white">{{ $i + 1 }}</span>
                            <p class="font-semibold">{{ $s[0] }}</p>
                            <p class="text-xs text-gray-500">{{ $s[1] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            <p class="text-center text-3xl text-gray-400" aria-hidden="true">↓</p>

            <div class="rounded-2xl border border-amber-300 bg-amber-50 p-4">
                <p class="mb-3 font-bold text-amber-900">③ النظام يسجل، والمدير يحسّن</p>
                <div class="flex flex-col items-stretch gap-2 md:flex-row md:items-center">
                    <div class="flex-1 rounded-xl bg-white p-3 text-center text-sm shadow-sm ring-1 ring-amber-200">
                        <p class="font-semibold">سجل البحث والتقييمات</p>
                        <p class="text-xs text-gray-500">يُحفظ تلقائياً</p>
                    </div>
                    <span class="text-center text-2xl text-amber-500" aria-hidden="true">←</span>
                    <div class="flex-1 rounded-xl bg-white p-3 text-center text-sm shadow-sm ring-1 ring-amber-200">
                        <p class="font-semibold">لوحة التحكم والتقارير</p>
                        <p class="text-xs text-gray-500">فجوات وأسوأ المقالات</p>
                    </div>
                    <span class="text-center text-2xl text-amber-500" aria-hidden="true">←</span>
                    <div class="flex-1 rounded-xl bg-white p-3 text-center text-sm shadow-sm ring-1 ring-amber-200">
                        <p class="font-semibold">يحسّن المحتوى</p>
                        <p class="text-xs text-gray-500">والحلقة تبدأ من ①</p>
                    </div>
                </div>
                <p class="mt-3 text-sm text-gray-700"><a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-analytics') }}">شرح التقارير</a>.</p>
            </div>
        </div>
    </x-guide.block>

    <x-guide.block heading="مثال توضيحي من الأول للآخر">
        <ol class="guide-steps">
            <li>
                <p><strong>يوم الاثنين:</strong> ثلاثة موظفين بحثوا عن «اللعبة بتطلب كود» ولم يجدوا شيئاً. ظهرت العبارة في «أكثر عمليات البحث بدون نتائج».</p>
            </li>
            <li>
                <p><strong>الثلاثاء:</strong> المدير يكتب المقال <code>GS-DIG-004</code> بحالة «مسودة»، ويضيف الرد المعتمد والخطوات وتعليمات التصعيد، ويختار «فئة التصعيد» الحسابات الرقمية، ثم يضيف مرادفاً «يطلب كود» ← «مقفولة».</p>
            </li>
            <li>
                <p><strong>الثلاثاء (لاحقاً):</strong> يغيّر الحالة إلى «بانتظار الاعتماد»، ثم يضغط «اعتماد» ← «تأكيد». يصل إشعار النشر للمديرين وقادة الفرق.</p>
            </li>
            <li>
                <p><strong>الأربعاء:</strong> عميل يتصل: «اللعبة مقفولة». الموظف يبحث، يفتح المقال، ينسخ الرد، ينفذ الخطوات، فتُحل المشكلة، ويضغط «مفيد».</p>
            </li>
            <li>
                <p><strong>الخميس:</strong> حالة أخرى لم تُحل. الموظف يفتح «قائمة تذكرة Accounts»، يجهز الثمانية بنود، يتأكد من فئة التصعيد، ويربط حساب POS إن لزم، ثم يضغط «تصعيد CRM» ويملأ النموذج فتُنشأ التذكرة ومعها الفئة وكود المقال.</p>
            </li>
            <li>
                <p><strong>نهاية الأسبوع:</strong> المدير يرى أن بحث «بدون نتائج» نزل إلى صفر والتقييمات «مفيد» ارتفعت. تحسّنت الحلقة.</p>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="من المسؤول عن ماذا؟">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 p-2 text-start">المرحلة</th>
                        <th class="border border-gray-300 p-2 text-start">المسؤول</th>
                        <th class="border border-gray-300 p-2 text-start">الدليل</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="border border-gray-300 p-2">كتابة ومراجعة ونشر المقالات</td><td class="border border-gray-300 p-2">مدير / مسؤول النظام</td><td class="border border-gray-300 p-2"><a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-articles') }}">إدارة المقالات</a></td></tr>
                    <tr><td class="border border-gray-300 p-2">التصنيفات والمرادفات والأشجار</td><td class="border border-gray-300 p-2">مدير / مسؤول النظام</td><td class="border border-gray-300 p-2"><a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-structure') }}">إدارة البنية</a></td></tr>
                    <tr><td class="border border-gray-300 p-2">البحث والرد والتصعيد</td><td class="border border-gray-300 p-2">الموظف</td><td class="border border-gray-300 p-2"><a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-hub') }}">دليل الموظف</a></td></tr>
                    <tr><td class="border border-gray-300 p-2">متابعة التقارير</td><td class="border border-gray-300 p-2">قائد الفريق والمدير</td><td class="border border-gray-300 p-2"><a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-analytics') }}">التقارير</a></td></tr>
                </tbody>
            </table>
        </div>
    </x-guide.block>
@endsection
