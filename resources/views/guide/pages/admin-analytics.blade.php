@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن تستخدم التقارير لتعرف ماذا يبحث عنه الموظفون ولا يجدونه، وأي المقالات لا تفيدهم، فتحسّن المحتوى بقرارات مبنية على أرقام.</p>
    </x-guide.block>

    <x-guide.block heading="قبل أن تبدأ">
        <ul class="list-disc space-y-1 ps-6">
            <li>دورك قائد فريق أو مدير أو مسؤول نظام (كلهم يرون التقارير).</li>
            <li>التقارير في «لوحة التحكم» ومجموعة «التقارير» بالقائمة الجانبية: «سجل البحث» و«تقييم المقالات».</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="1) أرقام لوحة التحكم">
        <p>افتح «لوحة التحكم» (الشرح المفصل في <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-overview') }}">نظرة عامة على لوحة الإدارة</a>). أهم رقمين:</p>
        <ul class="list-disc space-y-1 ps-6">
            <li><strong>بحث بدون نتائج:</strong> كلما زاد فهناك فجوات في المحتوى.</li>
            <li><strong>أكثر عمليات البحث بدون نتائج:</strong> قائمة الكلمات التي لم تعطِ نتيجة. كل كلمة متكررة هي مقال ناقص أو مرادف ناقص.</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="2) سجل البحث">
        <ol class="guide-steps">
            <li>
                <p>اضغط <strong>«سجل البحث»</strong>. كل عملية بحث يقوم بها أي موظف تظهر في جدول.</p>
                <x-guide.shot
                    file="admin-search-logs.png"
                    alt="جدول سجل البحث وفيه التاريخ والمستخدم والاستعلام وعدد النتائج وأول نتيجة"
                    caption="سجل البحث"
                    :marks="[[1, 4.6, 20.8], [2, 76.4, 29.2], [3, 55.6, 29.2], [4, 37.8, 29.2], [5, 25, 29.2], [6, 16.3, 29.2]]"
                />
                <ol class="mt-2 list-decimal space-y-1 ps-6 text-sm text-gray-700">
                    <li><strong>أيقونة الفلتر.</strong></li>
                    <li><strong>التاريخ:</strong> متى تمت العملية.</li>
                    <li><strong>المستخدم:</strong> الموظف الباحث.</li>
                    <li><strong>الاستعلام:</strong> ما كتبه بالضبط. «(featured)» يعني فتح الصفحة الرئيسية بدون كتابة شيء.</li>
                    <li><strong>النتائج:</strong> عدد المقالات التي وجدها. «0» يعني لا شيء.</li>
                    <li><strong>أول نتيجة:</strong> كود أول مقال ظهر له.</li>
                </ol>
            </li>
            <li>
                <p>لتحصر الفشل فقط: اضغط الأيقونة (1)، واختر في «بدون نتائج فقط» القيمة «نعم»، ثم «تطبيق التصفيات».</p>
                <x-guide.shot
                    file="admin-search-filter.png"
                    alt="نافذة التصفيات المفتوحة وفيها قائمة بدون نتائج فقط وزر تطبيق التصفيات"
                    caption="تصفية عمليات البحث الفاشلة"
                    :marks="[[1, 9.4, 9.4], [2, 55, 50.9], [3, 55, 66.7]]"
                />
                <p class="text-sm text-gray-700">(1) أيقونة الفلتر. (2) قائمة «بدون نتائج فقط». (3) «تطبيق التصفيات».</p>
            </li>
            <li>
                <p>لكل كلمة فاشلة قرّر: هل أضيف <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-structure') }}">مرادفاً</a>؟ أم أكتب <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-articles') }}">مقالاً جديداً</a>؟ أم الموظف أخطأ في الإملاء فقط؟</p>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="3) تقييم المقالات">
        <ol class="guide-steps">
            <li>
                <p>اضغط <strong>«تقييم المقالات»</strong>. يعرض كل تقييم «مفيد» أو «غير مفيد» سجّله الموظفون.</p>
                <x-guide.shot
                    file="admin-feedback.png"
                    alt="جدول تقييم المقالات وفيه التاريخ والمقال والموظف ومفيد وملاحظة، وفي الصورة لا توجد تقييمات بعد"
                    caption="تقييم المقالات (لا توجد تقييمات بعد في هذا المثال)"
                    :marks="[[1, 74, 44.9], [2, 56, 44.9], [3, 43.5, 44.9], [4, 29.5, 44.9], [5, 17, 44.9]]"
                />
                <ol class="mt-2 list-decimal space-y-1 ps-6 text-sm text-gray-700">
                    <li><strong>التاريخ.</strong></li>
                    <li><strong>المقال.</strong></li>
                    <li><strong>الموظف.</strong></li>
                    <li><strong>مفيد؟</strong></li>
                    <li><strong>ملاحظة.</strong></li>
                </ol>
            </li>
            <li>
                <p>راقب أيضاً جدول <strong>«تقييم المقالات (الأسوأ أولاً)»</strong> في لوحة التحكم. المقال الذي في رأس القائمة يحتاج مراجعتك أولاً.</p>
            </li>
            <li>
                <p>افتح المقال، وقارن الرد المعتمد والخطوات بالواقع، وعدّله من <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-articles') }}">شاشة المقالات</a>. تنبيه: حفظ التعديل يمسح كل تقييمات هذا المقال ليتمكن الموظفون من تقييمه من جديد. تحدث مع موظف قيّمه «غير مفيد» لتفهم السبب.</p>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="روتين أسبوعي مقترح (15 دقيقة)">
        <ol class="list-decimal space-y-1 ps-6">
            <li>اعتمد المقالات «بانتظار الاعتماد».</li>
            <li>افتح «سجل البحث» مع فلتر «بدون نتائج فقط»، واكتب مقالات أو مرادفات لأكثر الكلمات تكراراً.</li>
            <li>راجع أسوأ ثلاثة مقالات في التقييمات وحسّنها.</li>
            <li>اختبر ما عدّلته من لوحة الموظف.</li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="النتيجة المتوقعة" tone="result">
        <p>ينخفض رقم «بحث بدون نتائج» أسبوعاً بعد أسبوع، وترتفع نسبة التقييمات المفيدة.</p>
    </x-guide.block>

    <x-guide.block heading="أخطاء شائعة" tone="mistakes">
        <ul class="list-disc space-y-2 ps-6">
            <li>اعتبار كل بحث فاشل نقصاً في المحتوى؛ قد يكون خطأ إملائياً من الموظف.</li>
            <li>تجاهل «(featured)»؛ هو فتح للصفحة الرئيسية فقط وليس مشكلة.</li>
            <li>محاسبة موظف بسبب بحثه؛ الهدف تحسين المحتوى لا تقييم الأشخاص.</li>
            <li>تغيّر الأرقام يعتمد على الاستخدام الفعلي؛ لا تحكم على نظام جديد قبل أن يستخدمه الموظفون فعلاً.</li>
        </ul>
    </x-guide.block>
@endsection
