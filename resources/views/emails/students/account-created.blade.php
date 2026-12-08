<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بيانات الدخول إلى نظام الجامعة</title>
</head>
<body style="margin:0;padding:24px;background:#f4f6f8;font-family:Tahoma,Arial,sans-serif;direction:rtl;text-align:right;color:#263238;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:10px;padding:28px;">
        <h2 style="margin-top:0;color:#263238;">مرحباً {{ $studentName }}</h2>

        <p>تم إنشاء حسابك في نظام الجامعة بنجاح بعد تسجيل دفعتك المالية الأولى.</p>

        <p>يمكنك استخدام البيانات التالية لتسجيل الدخول:</p>

        <div style="background:#f4f6f8;border-radius:8px;padding:18px;line-height:2.2;">
            <div><strong>الرقم الجامعي:</strong> <span dir="ltr">{{ $studentNumber }}</span></div>
            <div><strong>البريد الإلكتروني:</strong> <span dir="ltr">{{ $email }}</span></div>
            <div><strong>كلمة المرور المؤقتة:</strong> <span dir="ltr">{{ $temporaryPassword }}</span></div>
        </div>

        <p style="margin-top:22px;">
            <a href="{{ url('/login') }}" style="display:inline-block;background:#263238;color:#ffffff;text-decoration:none;padding:12px 24px;border-radius:6px;">
                تسجيل الدخول إلى النظام
            </a>
        </p>

        <p style="color:#a33c28;">
            لأمان حسابك، سيُطلب منك تغيير كلمة المرور المؤقتة عند تسجيل الدخول لأول مرة.
        </p>

        <p>يرجى الاحتفاظ بهذه البيانات وعدم مشاركتها مع أي شخص.</p>

        <p style="margin-top:28px;">مع تحيات إدارة الجامعة</p>
    </div>
</body>
</html>