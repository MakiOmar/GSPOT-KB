@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>في نهاية هذه الصفحة ستعرف كيف تفتح قاعدة المعرفة، وتبحث عن مشكلة عميل، وتنسخ الرد المعتمد. لا تحتاج أي خبرة سابقة بالنظام، ولا تحتاج أن تقرأ الدليل كله قبل أن تبدأ.</p>
    </x-guide.block>

    <x-guide.block heading="ما هي قاعدة المعرفة باختصار؟">
        <p>هي مكتبة داخلية تجمع إجراءات الدعم المعتمدة في شركة Games Spot. بدل أن تسأل زميلك أو تتذكر الإجابة، تبحث في النظام فتجد <strong>الرد المعتمد</strong> الذي تقوله للعميل، و<strong>الخطوات</strong> التي تنفذها، ومتى <strong>تصعّد</strong> المشكلة لقسم آخر.</p>
        <x-guide.note type="tip">
            <p>كل مقال له كود ثابت مثل <code>GS-DIG-004</code>. قل هذا الكود لزميلك أو لقائد الفريق وسيصل لنفس المقال فوراً.</p>
        </x-guide.note>
    </x-guide.block>

    <x-guide.block heading="المثال الذي نستخدمه في كل الدليل">
        <p>عميل يتصل ويقول: <strong>«اللعبة مقفولة على PS5»</strong>. في الصفحات التالية ستتابع هذا الموقف خطوة بخطوة: تبحث، تفتح المقال <code>GS-DIG-004</code> (ظهور علامة القفل على اللعبة)، تنسخ الرد المعتمد، تنفذ الخطوات، وتصعّد إن لزم.</p>
    </x-guide.block>

    <x-guide.block heading="مسارك في اليوم الأول (حوالي 10 دقائق)">
        <ol class="guide-steps">
            <li>
                <p class="font-semibold">سجّل الدخول <span class="text-sm font-normal text-gray-500">(دقيقة)</span></p>
                <p>افتح رابط النظام الذي أعطاك إياه قائد فريقك وسجّل بحسابك الشخصي.</p>
                <a href="{{ route('guide.show', 'login') }}" class="text-emerald-700 underline">شرح تسجيل الدخول</a>
            </li>
            <li>
                <p class="font-semibold">تعرّف على الصفحة الرئيسية <span class="text-sm font-normal text-gray-500">(دقيقتان)</span></p>
                <p>ستجد صندوق البحث، ومقالات «يجب قراءته»، وقائمة التصنيفات.</p>
                <a href="{{ route('guide.show', 'agent-hub') }}" class="text-emerald-700 underline">شرح الصفحة الرئيسية</a>
            </li>
            <li>
                <p class="font-semibold">جرّب أول بحث <span class="text-sm font-normal text-gray-500">(دقيقتان)</span></p>
                <p>اكتب كلمات العميل كما سمعتها: <code>اللعبة مقفولة</code>، ثم اضغط «بحث».</p>
                <a href="{{ route('guide.show', 'agent-search') }}" class="text-emerald-700 underline">شرح البحث</a>
            </li>
            <li>
                <p class="font-semibold">افتح المقال واقرأه من الأعلى <span class="text-sm font-normal text-gray-500">(دقيقتان)</span></p>
                <p>أول ما تراه هو الرد المعتمد للعميل، وبعده التفاصيل والخطوات.</p>
                <a href="{{ route('guide.show', 'agent-article') }}" class="text-emerald-700 underline">شرح صفحة المقال</a>
            </li>
            <li>
                <p class="font-semibold">انسخ الرد المعتمد <span class="text-sm font-normal text-gray-500">(نصف دقيقة)</span></p>
                <p>اضغط «نسخ الرد» ثم الصقه في المحادثة مع العميل.</p>
            </li>
            <li>
                <p class="font-semibold">قيّم المقال <span class="text-sm font-normal text-gray-500">(نصف دقيقة)</span></p>
                <p>اضغط «مفيد» أو «غير مفيد». تقييمك يساعد المدير على تحسين المحتوى.</p>
                <a href="{{ route('guide.show', 'agent-feedback') }}" class="text-emerald-700 underline">شرح التقييم والمفضلة</a>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="أربع قواعد لا تنساها">
        <x-guide.note type="do">
            <p>ابحث في قاعدة المعرفة قبل أن ترد على العميل، حتى لو كنت تعرف الإجابة. المحتوى يُحدَّث.</p>
            <p>استخدم الرد المعتمد كما هو، وغيّر فقط اسم العميل أو التفاصيل الشخصية.</p>
        </x-guide.note>
        <x-guide.note type="dont">
            <p>لا ترسل «الملاحظات الداخلية» للعميل أبداً، فهي للموظفين فقط.</p>
            <p>لا تطلب من العميل كلمة المرور (Password) ولا كود التحقق بخطوتين (2FA)، ولا تعده بفك حظر أو استبدال قبل مراجعة قسم Accounts.</p>
        </x-guide.note>
    </x-guide.block>

    <x-guide.block heading="اختر طريقك">
        <div class="grid gap-4 sm:grid-cols-2">
            <a href="{{ route('guide.show', 'agent-hub') }}" class="rounded-xl border border-emerald-300 bg-white p-5 hover:bg-emerald-50">
                <p class="text-lg font-bold">أنا موظف دعم</p>
                <p class="mt-1 text-sm text-gray-600">أبحث عن حلول وأرد على العملاء.</p>
            </a>
            <a href="{{ route('guide.show', 'admin-overview') }}" class="rounded-xl border border-sky-300 bg-white p-5 hover:bg-sky-50">
                <p class="text-lg font-bold">أنا مدير أو قائد فريق</p>
                <p class="mt-1 text-sm text-gray-600">أدير المحتوى وأراجع التقارير.</p>
            </a>
        </div>
        <p class="text-sm text-gray-600">تريد الصورة الكبيرة أولاً؟ اقرأ <a class="text-emerald-700 underline" href="{{ route('guide.show', 'flow') }}">رحلة العمل الكاملة</a>. وإذا قابلت كلمة غريبة فارجع إلى <a class="text-emerald-700 underline" href="{{ route('guide.show', 'glossary') }}">قاموس المصطلحات</a>.</p>
    </x-guide.block>
@endsection
