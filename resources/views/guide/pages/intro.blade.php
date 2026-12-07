@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن تفهم لماذا نستخدم قاعدة المعرفة، ومن يستطيع فتح كل لوحة، وكيف يصل المحتوى من المدير إلى الموظف.</p>
    </x-guide.block>

    <x-guide.block heading="لماذا قاعدة معرفة؟">
        <ul class="list-disc space-y-1 ps-6">
            <li>إجابة واحدة معتمدة لكل موقف، فلا يختلف الرد من موظف لآخر.</li>
            <li>الموظف الجديد يتعلم أسرع لأن الخطوات مكتوبة أمامه.</li>
            <li>المدير يعرف ماذا يبحث عنه الموظفون ولا يجدونه، فيضيف المحتوى الناقص.</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="لوحتان في نظام واحد">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-emerald-300 bg-emerald-50 p-4">
                <p class="font-bold">لوحة الموظف <code>/agent</code></p>
                <p class="mt-1 text-sm">للقراءة والبحث: مقالات، ردود معتمدة، شجرة القرار، المساعد الذكي. يفتحها كل الموظفين.</p>
            </div>
            <div class="rounded-xl border border-sky-300 bg-sky-50 p-4">
                <p class="font-bold">لوحة الإدارة <code>/admin</code></p>
                <p class="mt-1 text-sm">لإدارة المحتوى والتقارير. يفتحها القائد والمدير فقط. الموظف العادي يرى صفحة «403 Forbidden».</p>
            </div>
        </div>
    </x-guide.block>

    <x-guide.block heading="من يفتح ماذا؟">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-100 text-start">
                        <th class="border border-gray-300 p-2 text-start">الدور</th>
                        <th class="border border-gray-300 p-2 text-start">لوحة الموظف</th>
                        <th class="border border-gray-300 p-2 text-start">لوحة الإدارة</th>
                        <th class="border border-gray-300 p-2 text-start">ماذا يستطيع؟</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-gray-300 p-2 font-semibold">موظف دعم (agent)</td>
                        <td class="border border-gray-300 p-2">نعم</td>
                        <td class="border border-gray-300 p-2">لا</td>
                        <td class="border border-gray-300 p-2">يبحث، يقرأ، ينسخ الرد، يقيّم، يضيف للمفضلة، يسأل المساعد الذكي.</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-300 p-2 font-semibold">قائد فريق (team_leader)</td>
                        <td class="border border-gray-300 p-2">نعم</td>
                        <td class="border border-gray-300 p-2">نعم، للتقارير فقط</td>
                        <td class="border border-gray-300 p-2">كل ما يفعله الموظف، ويرى لوحة المؤشرات وسجل البحث وتقييم المقالات.</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-300 p-2 font-semibold">مدير (manager)</td>
                        <td class="border border-gray-300 p-2">نعم</td>
                        <td class="border border-gray-300 p-2">نعم</td>
                        <td class="border border-gray-300 p-2">كل ما سبق، ويدير المقالات والتصنيفات والمرادفات وقوالب الرد وأشجار القرار، ويعتمد المقالات وينشرها.</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-300 p-2 font-semibold">مسؤول النظام (admin)</td>
                        <td class="border border-gray-300 p-2">نعم</td>
                        <td class="border border-gray-300 p-2">نعم</td>
                        <td class="border border-gray-300 p-2">كل صلاحيات المدير، وهو الوحيد الذي يحذف التصنيفات.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-guide.block>

    <x-guide.block heading="رحلة المقال: من المسودة إلى الموظف">
        <p>لكل مقال حالة تتحكم في من يراه:</p>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <tbody>
                    <tr>
                        <td class="border border-gray-300 p-2 font-semibold">مسودة</td>
                        <td class="border border-gray-300 p-2">قيد الكتابة. لا يراه الموظفون.</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-300 p-2 font-semibold">بانتظار الاعتماد</td>
                        <td class="border border-gray-300 p-2">جاهز للمراجعة. لا يراه الموظفون بعد.</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-300 p-2 font-semibold">منشور</td>
                        <td class="border border-gray-300 p-2">معتمد. يظهر في البحث والتصنيفات لكل الموظفين.</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-300 p-2 font-semibold">مؤرشف</td>
                        <td class="border border-gray-300 p-2">قديم. يختفي من لوحة الموظف.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-guide.note type="warn">
            <p>إذا قال لك موظف «المقال غير موجود» فغالباً هو ليس <strong>منشوراً</strong> بعد. اطلب من المدير مراجعة حالته.</p>
        </x-guide.note>
    </x-guide.block>

    <x-guide.block heading="التصنيفات الحالية">
        <p>تجد المقالات مقسمة إلى عشرة تصنيفات: الألعاب الرقمية والحسابات، الأوردرات والأونلاين، الشحن والتوصيل، الضمان والاستبدال، الصيانة والتنظيف، المنتجات والمخزون، المالية والمدفوعات، الشكاوى والتصعيد، الفروع والمعلومات، ردود خدمة العملاء.</p>
    </x-guide.block>
@endsection
