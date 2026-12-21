@extends('guide.layout')

@section('content')
    <p class="no-print mb-4 text-sm text-gray-600">اضغط <code>Ctrl + P</code> لطباعة هذه الصفحة أو حفظها PDF.</p>

    <div class="print-full space-y-5">
        <x-guide.block heading="الورقة السريعة للمدير وقائد الفريق" tone="goal">
            <p>الروتين الأسبوعي والاختصارات في صفحة واحدة.</p>
        </x-guide.block>

        <x-guide.block heading="الروتين الأسبوعي (15 دقيقة)">
            <ol class="list-decimal space-y-2 ps-6">
                <li><strong>لوحة التحكم:</strong> إن كان «بانتظار الاعتماد» أكبر من صفر، افتح «المقالات» وفلتر بالحالة.</li>
                <li><strong>اعتمد:</strong> «تعديل» لقراءة المقال، ثم «اعتماد» ← «تأكيد».</li>
                <li><strong>سجل البحث:</strong> فلتر «بدون نتائج فقط». لكل كلمة متكررة: مقال جديد أو مرادف.</li>
                <li><strong>تقييم المقالات:</strong> حسّن أسوأ ثلاثة مقالات.</li>
                <li><strong>اختبر</strong> من لوحة الموظف: ابحث وافتح المقال وتأكد من النتيجة.</li>
            </ol>
        </x-guide.block>

        <x-guide.block heading="أين أجد ماذا؟">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 p-2 text-start">أريد أن...</th>
                            <th class="border border-gray-300 p-2 text-start">اذهب إلى</th>
                            <th class="border border-gray-300 p-2 text-start">من يستطيع</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td class="border border-gray-300 p-2">أنشر أو أعدّل مقالاً</td><td class="border border-gray-300 p-2">المحتوى ← المقالات</td><td class="border border-gray-300 p-2">مدير، مسؤول</td></tr>
                        <tr><td class="border border-gray-300 p-2">أضيف قسماً</td><td class="border border-gray-300 p-2">المحتوى ← التصنيفات</td><td class="border border-gray-300 p-2">مدير، مسؤول (الحذف: مسؤول فقط)</td></tr>
                        <tr><td class="border border-gray-300 p-2">أحسّن البحث</td><td class="border border-gray-300 p-2">القوالب والبحث ← المرادفات</td><td class="border border-gray-300 p-2">مدير، مسؤول</td></tr>
                        <tr><td class="border border-gray-300 p-2">أبني أسئلة نعم/لا</td><td class="border border-gray-300 p-2">القوالب والبحث ← أشجار القرار</td><td class="border border-gray-300 p-2">مدير، مسؤول</td></tr>
                        <tr><td class="border border-gray-300 p-2">أعرف ما لم يجده الموظفون</td><td class="border border-gray-300 p-2">التقارير ← سجل البحث</td><td class="border border-gray-300 p-2">قائد، مدير، مسؤول</td></tr>
                        <tr><td class="border border-gray-300 p-2">أعرف المقالات الضعيفة</td><td class="border border-gray-300 p-2">التقارير ← تقييم المقالات</td><td class="border border-gray-300 p-2">قائد، مدير، مسؤول</td></tr>
                    </tbody>
                </table>
            </div>
        </x-guide.block>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-guide.note type="do">
                <p>راجع المقال قبل الاعتماد، وتأكد أن «فئة التصعيد» محددة.</p>
                <p>اختر الحالة «منشور» عند الجاهزية.</p>
                <p>ضع المعلومات الداخلية في «ملاحظات داخلية».</p>
                <p>اختبر بعد النشر من لوحة الموظف.</p>
            </x-guide.note>
            <x-guide.note type="dont">
                <p>لا تغيّر كود مقال منشور.</p>
                <p>لا تحذف مقالاً قديماً؛ أرشفه.</p>
                <p>لا تفعّل «آمن للعميل» قبل مراجعة الرد.</p>
                <p>لا تكتب مفاتيح أو كلمات مرور في المقالات.</p>
            </x-guide.note>
        </div>
    </div>
@endsection
