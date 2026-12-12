@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن تضيف موظفين ومديرين جدد، وتغيّر أدوارهم أو كلمات مرورهم، من قائمة «المستخدمون» في لوحة الإدارة.</p>
    </x-guide.block>

    <x-guide.block heading="قبل أن تبدأ">
        <ul class="list-disc space-y-1 ps-6">
            <li>هذا القسم يظهر فقط لحساب <strong>مسؤول النظام</strong> (دور admin). المديرون وقادة الفرق لا يرونه.</li>
            <li>افتح لوحة الإدارة من <code>/admin</code>.</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="الخطوات">
        <ol class="guide-steps">
            <li>
                <p>من القائمة الجانبية تحت مجموعة <strong>«النظام»</strong> اضغط <strong>«المستخدمون»</strong>. ستجد جدولاً بالاسم والبريد والدور.</p>
            </li>
            <li>
                <p>لإضافة مستخدم: اضغط <strong>«مستخدم جديد»</strong>، ثم املأ:</p>
                <ul class="mt-2 list-disc space-y-1 ps-6 text-sm text-gray-700">
                    <li><strong>الاسم</strong></li>
                    <li><strong>البريد</strong> (يستخدم لتسجيل الدخول)</li>
                    <li><strong>كلمة المرور</strong></li>
                    <li><strong>الدور</strong> — اختر دوراً واحداً:
                        <ul class="mt-1 list-disc space-y-1 ps-6">
                            <li><strong>موظف:</strong> لوحة الموظف فقط.</li>
                            <li><strong>تيم ليدر:</strong> لوحة الموظف + تقارير الإدارة.</li>
                            <li><strong>مدير (محتوى واعتماد):</strong> إدارة المحتوى والاعتماد — بدون قائمة المستخدمين.</li>
                            <li><strong>مسؤول نظام (إدارة المستخدمين):</strong> كل شيء بما فيه إدارة المستخدمين. لا تخلطه مع «مدير».</li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li>
                <p>للتعديل: اضغط «تعديل» على الصف. غيّر الاسم أو البريد أو الدور. <strong>اترك كلمة المرور فارغة</strong> إن لم ترد تغييرها.</p>
            </li>
            <li>
                <p>للحذف: من صفحة التعديل أو من الصف، اضغط «حذف». لا يمكنك حذف حسابك أنت.</p>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="النتيجة المتوقعة" tone="result">
        <p>المستخدم الجديد يستطيع الدخول فوراً بالبريد وكلمة المرور. الموظف يفتح <code>/agent</code>، والمدير ومسؤول النظام يفتحان أيضاً <code>/admin</code>.</p>
    </x-guide.block>

    <x-guide.block heading="أخطاء شائعة" tone="mistakes">
        <ul class="list-disc space-y-2 ps-6">
            <li>لا ترى «المستخدمون» في القائمة: دورك «مدير» وليس «مسؤول نظام». من حساب مسؤول النظام غيّر الدور إلى «مسؤول نظام (إدارة المستخدمين)»، ثم سجّل الخروج وادخل من جديد.</li>
            <li>«403» بعد ترقية موظف إلى مدير: اطلب منه تسجيل الخروج ثم الدخول من جديد، أو افتح <code>/admin</code> مباشرة.</li>
            <li>نسيت كلمة مرور مسؤول النظام الوحيد: استخدم قاعدة البيانات أو <code>php artisan tinker</code> محلياً لإعادة التعيين — لا تحذف آخر مسؤول من الواجهة إن كنت تعتمد عليه.</li>
        </ul>
    </x-guide.block>
@endsection
