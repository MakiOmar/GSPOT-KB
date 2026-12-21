@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>هذه الصفحة للمطورين والمسؤول التقني فقط: تشغيل النظام محلياً، المتغيرات المطلوبة، وواجهة الـ API التي يمكن لنظام آخر (مثل شات دعم المتجر) استدعاءها.</p>
        <x-guide.note type="warn">
            <p>لا تكتب مفاتيح حقيقية (<code>OPENAI_API_KEY</code> أو <code>KB_MACHINE_API_TOKEN</code> أو <code>POS_API_CALLER_SECRET</code>) في هذا الدليل أو في الكود أو في أي commit. مكانها ملف <code>.env</code> على كل بيئة فقط.</p>
        </x-guide.note>
    </x-guide.block>

    <x-guide.block heading="التشغيل المحلي (WAMP)">
        <ol class="guide-steps">
            <li><p>انسخ <code>.env.example</code> إلى <code>.env</code>، ثم شغّل: <code>composer install</code> و<code>php artisan key:generate</code> و<code>php artisan migrate --seed</code>.</p></li>
            <li><p>شغّل <code>npm install</code> ثم <code>npm run build</code> لبناء ملفات التنسيق (ومنها تنسيق هذا الدليل).</p></li>
            <li><p>Apache يعمل على المنفذ <strong>8080</strong> لأن IIS يستخدم المنفذ 80. الرابط المحلي هو رابط <code>APP_URL</code> في <code>.env</code> ويجب أن يطابق <code>ASSET_URL</code>.</p></li>
            <li><p>حسابات الاختبار المحلية للأدوار الأربعة (admin و manager و leader و agent) موجودة في <code>docs/CONFIGURATION.md</code>. للاستخدام المحلي فقط ولا تُنشأ على الإنتاج.</p></li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="المتغيرات المهمة">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 p-2 text-start">المتغير</th>
                        <th class="border border-gray-300 p-2 text-start">الغرض</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="border border-gray-300 p-2"><code>POS_BASE_URL</code></td><td class="border border-gray-300 p-2">رابط POS العام لفتح التذكرة بعد إنشائها.</td></tr>
                    <tr><td class="border border-gray-300 p-2"><code>POS_API_BASE</code></td><td class="border border-gray-300 p-2">رابط POS من الخادم لواجهة التصعيد. على الشبكة الداخلية: <code>http://pos:8080</code>.</td></tr>
                    <tr><td class="border border-gray-300 p-2"><code>POS_API_CALLER_SECRET</code></td><td class="border border-gray-300 p-2">نفس سر POS <code>KB_API_CALLER_SECRET</code>. إن كان فارغاً لا يظهر زر «تصعيد CRM».</td></tr>
                    <tr><td class="border border-gray-300 p-2"><code>ACCOUNTS_BASE_URL</code></td><td class="border border-gray-300 p-2">رابط قسم الحسابات لزر «فتح الحسابات».</td></tr>
                    <tr><td class="border border-gray-300 p-2"><code>KB_MACHINE_API_TOKEN</code></td><td class="border border-gray-300 p-2">رمز الوصول لواجهة الـ API.</td></tr>
                    <tr><td class="border border-gray-300 p-2"><code>KB_AI_ENABLED</code></td><td class="border border-gray-300 p-2">تفعيل المساعد الذكي.</td></tr>
                    <tr><td class="border border-gray-300 p-2"><code>OPENAI_API_KEY</code></td><td class="border border-gray-300 p-2">مفتاح OpenAI. بدونه تظهر للموظف رسالة «OpenAI غير مفعّل».</td></tr>
                    <tr><td class="border border-gray-300 p-2"><code>OPENAI_MODEL</code> وأخواتها</td><td class="border border-gray-300 p-2">النموذج والحدود (انظر <code>docs/CONFIGURATION.md</code>).</td></tr>
                </tbody>
            </table>
        </div>
        <p class="mt-2 text-sm text-gray-600">بعد تغيير <code>.env</code> شغّل <code>php artisan config:clear</code>. الكود يقرأ الإعدادات من <code>config/kb.php</code> وليس من <code>env()</code> مباشرة.</p>
    </x-guide.block>

    <x-guide.block heading="واجهة الـ API">
        <p>كل الطلبات تحتاج ترويسة <code>Authorization: Bearer ...</code> بقيمة <code>KB_MACHINE_API_TOKEN</code>. رمز غير موجود أو خاطئ يعيد <code>401</code>. تُرجع الواجهة المقالات <strong>المنشورة</strong> و<strong>«آمن للعميل»</strong> فقط، ولا تتضمن الملاحظات الداخلية أو التصعيد.</p>

        <h3 class="mt-4 font-bold">البحث</h3>
@verbatim
        <pre dir="ltr" class="overflow-x-auto rounded-lg bg-gray-900 p-4 text-start text-xs leading-6 text-gray-100">GET /api/v1/search?q=اللعبة+مقفولة
Authorization: Bearer &lt;TOKEN&gt;

{
  "data": [
    {
      "code": "GS-DIG-004",
      "title": "...",
      "description": "...",
      "approved_reply": "...",
      "category": "..."
    }
  ]
}</pre>
@endverbatim

        <h3 class="mt-4 font-bold">مقال واحد</h3>
@verbatim
        <pre dir="ltr" class="overflow-x-auto rounded-lg bg-gray-900 p-4 text-start text-xs leading-6 text-gray-100">GET /api/v1/articles/GS-DIG-004
Authorization: Bearer &lt;TOKEN&gt;</pre>
@endverbatim
        <p class="text-sm text-gray-600">يعيد <code>404</code> إذا لم يكن المقال منشوراً أو غير «آمن للعميل».</p>

        <h3 class="mt-4 font-bold">سؤال للمساعد الذكي</h3>
@verbatim
        <pre dir="ltr" class="overflow-x-auto rounded-lg bg-gray-900 p-4 text-start text-xs leading-6 text-gray-100">POST /api/v1/ask
Authorization: Bearer &lt;TOKEN&gt;
Content-Type: application/json

{
  "question": "اللعبة مقفولة على PS5",
  "audience": "customer",
  "conversation_id": null,
  "history": []
}</pre>
@endverbatim
        <p class="text-sm text-gray-600"><code>audience=customer</code> يستخدم الحقول الآمنة للعميل فقط، و<code>staff</code> يشمل الإجراءات الداخلية. التفاصيل الكاملة في <code>docs/AI_ASSISTANT.md</code> و<code>docs/SUPPORTCHAT_BRIDGE.md</code>.</p>
    </x-guide.block>

    <x-guide.block heading="هذا الدليل نفسه">
        <ul class="list-disc space-y-1 ps-6">
            <li>الصفحات في <code>resources/views/guide/pages/</code> وقائمتها في <code>config/guide.php</code>. الصور في <code>public/img/guide/</code>.</li>
            <li>الدخول مطلوب، وأدوار الموظفين الأربعة فقط تستطيع فتحه.</li>
            <li>كيف تحدّث الصفحات والصور عند تغيير الواجهة: <code>docs/GUIDE_MAINTENANCE.md</code>.</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="أخطاء شائعة" tone="mistakes">
        <ul class="list-disc space-y-2 ps-6">
            <li>الرد <code>401</code>: الرمز غير مضبوط أو خاطئ.</li>
            <li>نتائج فارغة من الـ API رغم وجود المقال: المقال غير منشور أو غير «آمن للعميل».</li>
            <li>واجهة بدون ألوان محلياً: تحقق من المنفذ 8080 وتطابق <code>APP_URL</code> و<code>ASSET_URL</code> (راجع <a class="text-emerald-700 underline" href="{{ route('guide.show', 'faq') }}">الأسئلة الشائعة</a>).</li>
        </ul>
    </x-guide.block>
@endsection
