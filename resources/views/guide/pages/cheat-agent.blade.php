@extends('guide.layout')

@section('content')
    <p class="no-print mb-4 text-sm text-gray-600">اضغط <code>Ctrl + P</code> لطباعة هذه الصفحة أو حفظها PDF وتعليقها بجانب شاشتك.</p>

    <div class="print-full space-y-5">
        <x-guide.block heading="الورقة السريعة للموظف" tone="goal">
            <p>كل ما تحتاجه أثناء المكالمة في صفحة واحدة.</p>
        </x-guide.block>

        <x-guide.block heading="أثناء المكالمة، خطوة بخطوة">
            <ol class="list-decimal space-y-2 ps-6">
                <li><strong>ابحث</strong> بكلمات العميل في صندوق البحث، ثم «بحث».</li>
                <li><strong>افتح</strong> أنسب نتيجة، وتأكد أن عنوانها يطابق المشكلة.</li>
                <li><strong>انسخ</strong> «الرد المعتمد» بزر «نسخ الرد» والصقه للعميل.</li>
                <li><strong>نفّذ</strong> «الخطوات» المناسبة لحالة العميل (أو «شجرة القرار» إن وُجدت).</li>
                <li>لم تُحل؟ <strong>صعّد</strong>: اقرأ «قائمة التذكرة» و«تعليمات التصعيد»، وتأكد من «فئة التصعيد»، ثم «تصعيد CRM». اربط حساب POS إذا طُلب منك ذلك.</li>
                <li><strong>قيّم</strong> المقال: «مفيد» أو «غير مفيد».</li>
            </ol>
        </x-guide.block>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-guide.note type="do">
                <p>ابحث قبل أن ترد.</p>
                <p>استخدم الرد المعتمد.</p>
                <p>جهّز بيانات التصعيد كاملة.</p>
                <p>قيّم المقال بعد الاستخدام.</p>
            </x-guide.note>
            <x-guide.note type="dont">
                <p>لا ترسل الملاحظات الداخلية للعميل.</p>
                <p>لا تطلب Password أو 2FA.</p>
                <p>لا تعد بفك حظر أو استبدال قبل Accounts.</p>
                <p>لا تشارك كلمة مرورك.</p>
            </x-guide.note>
        </div>

        <x-guide.block heading="قائمة تذكرة Accounts (8 بنود)">
            <ul class="grid list-disc gap-1 ps-6 sm:grid-cols-2">
                <li>اسم العميل ورقم الهاتف</li>
                <li>اسم اللعبة / المنتج</li>
                <li>الجهاز: PS4 أو PS5</li>
                <li>نوع الأكونت: Primary أو Secondary</li>
                <li>وصف المشكلة + لقطات شاشة</li>
                <li>خطوات استكشاف الأخطاء المنفّذة</li>
                <li>رقم الأوردر / الفاتورة إن وُجد</li>
                <li>حالة الضمان</li>
            </ul>
        </x-guide.block>

        <x-guide.block heading="إذا لم تجد الإجابة">
            <ul class="list-disc space-y-1 ps-6">
                <li>اختصر الكلمات أو جرّب مرادفاً أو كود المقال.</li>
                <li>تصفّح التصنيف المناسب من الرئيسية.</li>
                <li>اسأل «المساعد الذكي» (إن كان مفعّلاً).</li>
                <li>أخبر قائد فريقك لتُضاف المعلومة.</li>
            </ul>
        </x-guide.block>
    </div>
@endsection
