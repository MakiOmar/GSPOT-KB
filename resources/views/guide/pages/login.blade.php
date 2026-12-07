@extends('guide.layout')

@section('content')
    <x-guide.block heading="الهدف" tone="goal">
        <p>أن تدخل النظام بحسابك الشخصي وتتأكد أنك في اللوحة الصحيحة، وأن تعرف كيف تخرج منه بأمان.</p>
    </x-guide.block>

    <x-guide.block heading="قبل أن تبدأ">
        <ul class="list-disc space-y-1 ps-6">
            <li>اطلب من قائد فريقك <strong>رابط النظام</strong> والبريد الإلكتروني وكلمة المرور الخاصة بك.</li>
            <li>الموظف يدخل من صفحة الموظف (<code>/agent</code>). المدير والقائد يدخلون من صفحة الإدارة (<code>/admin</code>) أو من صفحة الموظف.</li>
            <li>استخدم متصفحاً حديثاً مثل Chrome أو Edge.</li>
        </ul>
    </x-guide.block>

    <x-guide.block heading="الخطوات">
        <ol class="guide-steps">
            <li>
                <p>افتح رابط صفحة الدخول. ستظهر لك بطاقة تحمل عنوان <strong>«دخول الموظفين»</strong>.</p>
                <x-guide.shot
                    file="login.png"
                    alt="صفحة تسجيل دخول الموظفين وفيها حقل البريد الإلكتروني وحقل كلمة المرور وزر تسجيل الدخول"
                    caption="صفحة دخول الموظفين"
                    :marks="[[1, 89.2, 43.6], [2, 89.2, 60.2], [3, 89.2, 79.9]]"
                />
            </li>
            <li>
                <p><strong>اكتب بريدك الإلكتروني</strong> في الحقل الأول (العلامة 1).</p>
            </li>
            <li>
                <p><strong>اكتب كلمة المرور</strong> في الحقل الثاني (العلامة 2). يمكنك الضغط على أيقونة العين لتتأكد مما كتبته.</p>
            </li>
            <li>
                <p>اضغط <strong>«تسجيل الدخول»</strong> (العلامة 3). خانة «تذكرني» اتركها فارغة على أي جهاز مشترك.</p>
            </li>
            <li>
                <p>لتخرج من النظام: اضغط على دائرة اسمك في أعلى الصفحة، ثم اختر <strong>«تسجيل الخروج»</strong>.</p>
                <x-guide.shot
                    file="user-menu.png"
                    alt="قائمة المستخدم المفتوحة وفيها اسم المستخدم وخيارات المظهر وزر تسجيل الخروج"
                    caption="قائمة المستخدم"
                    :marks="[[1, 14.8, 14.5], [2, 61, 76.4]]"
                />
                <p class="text-sm text-gray-600">العلامة 1: زر قائمة المستخدم. العلامة 2: تسجيل الخروج. الخيارات الثلاثة فوقه لتغيير المظهر (نهاري، ليلي، حسب النظام).</p>
            </li>
        </ol>
    </x-guide.block>

    <x-guide.block heading="النتيجة المتوقعة" tone="result">
        <p>تنتقل إلى صفحة <strong>«مركز دعم المعرفة»</strong> وفيها صندوق البحث. هذه هي <a class="text-emerald-700 underline" href="{{ route('guide.show', 'agent-hub') }}">الصفحة الرئيسية للموظف</a>.</p>
    </x-guide.block>

    <x-guide.block heading="أخطاء شائعة" tone="mistakes">
        <ul class="list-disc space-y-3 ps-6">
            <li>
                <p><strong>ظهرت رسالة «بيانات الاعتماد هذه غير متطابقة مع البيانات المسجلة لدينا».</strong> راجع البريد وكلمة المرور، وتأكد أن لغة الكيبورد إنجليزية وأن زر Caps Lock مغلق. إن لم تنجح اطلب من قائد الفريق إعادة تعيين كلمة المرور.</p>
            </li>
            <li>
                <p><strong>ظهرت صفحة بيضاء مكتوب عليها «403 Forbidden».</strong> أنت سجلت بحساب موظف وحاولت فتح لوحة الإدارة. ارجع إلى لوحة الموظف.</p>
                <x-guide.shot
                    file="admin-403.png"
                    alt="صفحة بيضاء مكتوب عليها 403 Forbidden"
                    caption="هكذا تظهر لوحة الإدارة لحساب موظف"
                />
            </li>
            <li>
                <p><strong>الصفحة تظهر بدون ألوان أو بشكل غريب.</strong> اضغط <code>Ctrl + F5</code>. إن استمرت المشكلة راجع <a class="text-emerald-700 underline" href="{{ route('guide.show', 'faq') }}">الأسئلة الشائعة</a>.</p>
            </li>
        </ul>
        <x-guide.note type="dont">
            <p>لا تشارك كلمة مرورك مع زميل، ولا تفعّل «تذكرني» على جهاز مشترك.</p>
        </x-guide.note>
    </x-guide.block>
@endsection
