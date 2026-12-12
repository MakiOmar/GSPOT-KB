@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن تدخل لوحة الإدارة وتفهم أجزاءها: لوحة التحكم، والقوائم الجانبية، وما الذي يظهر لك حسب دورك (مدير أو قائد فريق).</p>
    </x-guide.block>

    <x-guide.block heading="قبل أن تبدأ">
        <ul class="list-disc space-y-1 ps-6">
            <li>حسابك بدور <strong>مدير</strong> أو <strong>قائد فريق</strong> أو <strong>مسؤول النظام</strong>. حساب الموظف يرى «403 Forbidden» عند فتح لوحة الإدارة.</li>
            <li>الرابط هو نفس رابط النظام لكن بنهاية <code>/admin</code>. ويمكنك أيضاً الضغط على «لوحة الإدارة» من أعلى هذا الدليل.</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="الخطوات">
        <ol class="guide-steps">
            <li>
                <p>افتح <code>/admin</code>. ستظهر بطاقة دخول مشابهة لصفحة الموظف، بعنوان «دخول الإدارة».</p>
                <x-guide.shot
                    file="admin-login.png"
                    alt="صفحة تسجيل دخول لوحة الإدارة وفيها حقل البريد وكلمة المرور وزر تسجيل الدخول"
                    caption="دخول لوحة الإدارة"
                    :marks="[[1, 89.2, 43.6], [2, 89.2, 60.2], [3, 89.2, 79.9]]"
                />
                <p class="text-sm text-gray-700">اكتب بريدك (1) وكلمة المرور (2) ثم اضغط «تسجيل الدخول» (3).</p>
            </li>
            <li>
                <p>تفتح <strong>«لوحة التحكم»</strong>. تعرّف على أجزائها:</p>
                <x-guide.shot
                    file="admin-dashboard.png"
                    alt="لوحة التحكم في لوحة الإدارة وفيها أربع بطاقات إحصائية وجدولان للتقارير وقائمة جانبية بالأقسام"
                    caption="لوحة التحكم"
                    :marks="[[1, 76.2, 25.3], [2, 57.4, 30.3], [3, 39.5, 30.3], [4, 21.5, 30.3], [5, 3.5, 30.3], [6, 73.4, 54.4], [7, 5.9, 8.6]]"
                />
                <ol class="mt-2 list-decimal space-y-1 ps-6 text-sm text-gray-700">
                    <li><strong>القائمة الجانبية:</strong> مجموعات: «المحتوى» (التصنيفات، المقالات)، «القوالب والبحث» (قوالب الرد، أشجار القرار، المرادفات)، «التقارير» (سجل البحث، تقييم المقالات)، و«النظام» (المستخدمون — لمسؤول النظام فقط).</li>
                    <li><strong>مقالات منشورة:</strong> عدد المقالات المتاحة للموظفين.</li>
                    <li><strong>بانتظار الاعتماد:</strong> مقالات تحتاج مراجعتك. إذا كان الرقم أكبر من صفر فابدأ منها.</li>
                    <li><strong>بحث بدون نتائج:</strong> عدد عمليات البحث التي لم تعطِ موظفاً أي مقال، أي «فجوات معرفة محتملة».</li>
                    <li><strong>تقييمات مفيدة:</strong> نسبة التقييمات «مفيد» مقابل «غير مفيد» (مثال: 0 / 0 يعني لا توجد تقييمات بعد).</li>
                    <li><strong>أكثر عمليات البحث بدون نتائج</strong> وتحتها «تقييم المقالات (الأسوأ أولاً)»: جدولان يخبرانك ماذا تعمل أولاً.</li>
                    <li><strong>جرس الإشعارات:</strong> يصلك إشعار عند نشر مقال جديد أو تعديل مقال منشور.</li>
                </ol>
            </li>
            <li>
                <p>اضغط على أي عنصر في القائمة الجانبية للانتقال إليه. لتخرج: دائرة اسمك ثم «تسجيل الخروج».</p>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="ماذا يظهر لكل دور؟">
        <ul class="list-disc space-y-1 ps-6">
            <li><strong>قائد الفريق:</strong> يرى لوحة التحكم وسجل البحث وتقييم المقالات فقط، دون «المحتوى» و«القوالب والبحث».</li>
            <li><strong>المدير:</strong> يرى المحتوى والقوالب والتقارير ويستطيع اعتماد المقالات، دون «المستخدمون».</li>
            <li><strong>مسؤول النظام:</strong> يرى كل الأقسام بما فيها <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-users') }}">إدارة المستخدمين</a>.</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="النتيجة المتوقعة" tone="result">
        <p>ترى لوحة التحكم بأرقامها، وتعرف أين تذهب: <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-articles') }}">إدارة المقالات</a>، <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-structure') }}">إدارة البنية</a>، أو <a class="text-emerald-700 underline" href="{{ route('guide.show', 'admin-analytics') }}">التقارير</a>.</p>
    </x-guide.block>

    <x-guide.block heading="أخطاء شائعة" tone="mistakes">
        <ul class="list-disc space-y-2 ps-6">
            <li>«403 Forbidden» بعد الدخول: حسابك دور موظف. اطلب من المسؤول تعديل دورك.</li>
            <li>لا ترى «المقالات» في القائمة: دورك قائد فريق، وهذا طبيعي.</li>
            <li>الصفحة تظهر بلا ألوان: اضغط <code>Ctrl + F5</code> أو راجع <a class="text-emerald-700 underline" href="{{ route('guide.show', 'faq') }}">الأسئلة الشائعة</a>.</li>
        </ul>
    </x-guide.block>
@endsection
