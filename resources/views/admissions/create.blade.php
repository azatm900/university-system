
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقديم الإلكتروني | جامعة العلوم الصحية</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #f5f8f7;
        }
        .form-input {
            width: 100%;
            border: 1px solid #dce5e1;
            border-radius: 10px;
            padding: 11px 13px;
            background: #fff;
            color: #263b35;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-input:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(15,118,110,.10);
        }
        .field-label {
            display: block;
            font-size: .9rem;
            font-weight: 600;
            color: #344b43;
            margin-bottom: 7px;
        }
        .section-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #115e59;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5eeea;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="min-h-screen py-8 px-4">

<div class="max-w-5xl mx-auto">

    <header class="text-center mb-8">
        <img src="{{ asset('images/logo.png') }}"
             alt="شعار الجامعة"
             class="h-24 w-24 object-contain mx-auto mb-4">

        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800">
            جامعة العلوم الصحية
        </h1>

        <p class="text-teal-700 font-bold mt-2">
            فرع ولاية نهر النيل
        </p>

        <p class="text-slate-500 mt-3">
            استمارة التقديم الإلكتروني
        </p>
    </header>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            <p class="font-bold mb-2">يرجى مراجعة البيانات التالية:</p>
            <ul class="list-disc pr-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admissions.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 md:p-8">

        @csrf

        {{-- البيانات الشخصية --}}
        <section class="mb-10">
            <h2 class="section-title">أولاً: البيانات الشخصية</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="field-label">الاسم الكامل *</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}"
                           class="form-input" required maxlength="255">
                </div>

                <div>
                    <label class="field-label">البريد الإلكتروني *</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-input" required maxlength="255">
                </div>

                <div>
                    <label class="field-label">الرقم الوطني</label>
                    <input type="text" name="national_id" value="{{ old('national_id') }}"
                           class="form-input" maxlength="100">
                </div>

                <div>
                    <label class="field-label">تاريخ الميلاد *</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                           class="form-input" required>
                </div>

                <div>
                    <label class="field-label">النوع *</label>
                    <select name="gender" class="form-input" required>
                        <option value="">اختر النوع</option>
                        <option value="male" @selected(old('gender') === 'male')>ذكر</option>
                        <option value="female" @selected(old('gender') === 'female')>أنثى</option>
                    </select>
                </div>

                <div>
                    <label class="field-label">رقم الهاتف *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}"
                           class="form-input" required maxlength="30">
                </div>

                <div class="md:col-span-2">
                    <label class="field-label">العنوان الحالي</label>
                    <textarea name="address" rows="2" class="form-input">{{ old('address') }}</textarea>
                </div>
            </div>
        </section>

        {{-- البيانات الأكاديمية --}}
        <section class="mb-10">
            <h2 class="section-title">ثانياً: البيانات الأكاديمية</h2>

            <div>
                <label class="field-label">البرنامج الأكاديمي المطلوب *</label>
                <select name="program_id" class="form-input" required>
                    <option value="">اختر البرنامج الأكاديمي</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}"
                            @selected(old('program_id') == $program->id)>
                            {{ $program->name }}
                            @if($program->name_en)
                                - {{ $program->name_en }}
                            @endif
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-2">
                    يمكنك التقديم لبرنامج أكاديمي واحد فقط.
                </p>
            </div>
        </section>

        {{-- بيانات الأسرة --}}
        <section class="mb-10">
            <h2 class="section-title">ثالثاً: بيانات الأسرة والعنوان</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="field-label">اسم ولي الأمر</label>
                    <input type="text" name="next_of_kin_name"
                           value="{{ old('next_of_kin_name') }}" class="form-input">
                </div>

                <div>
                    <label class="field-label">هاتف ولي الأمر</label>
                    <input type="tel" name="next_of_kin_phone"
                           value="{{ old('next_of_kin_phone') }}" class="form-input">
                </div>

                <div>
                    <label class="field-label">اسم الأم</label>
                    <input type="text" name="mother_name"
                           value="{{ old('mother_name') }}" class="form-input">
                </div>

                <div>
                    <label class="field-label">هاتف الأم</label>
                    <input type="tel" name="mother_phone"
                           value="{{ old('mother_phone') }}" class="form-input">
                </div>

                <div>
                    <label class="field-label">الولاية</label>
                    <input type="text" name="state" value="{{ old('state') }}" class="form-input">
                </div>

                <div>
                    <label class="field-label">المحلية / المنطقة</label>
                    <input type="text" name="district" value="{{ old('district') }}" class="form-input">
                </div>

                <div>
                    <label class="field-label">الحي / المربع</label>
                    <input type="text" name="block" value="{{ old('block') }}" class="form-input">
                </div>

                <div>
                    <label class="field-label">المهنة</label>
                    <input type="text" name="occupation" value="{{ old('occupation') }}" class="form-input">
                </div>

                <div>
                    <label class="field-label">تاريخ التعيين إن وجد</label>
                    <input type="date" name="appointment_date"
                           value="{{ old('appointment_date') }}" class="form-input">
                </div>
            </div>
        </section>

        {{-- المستندات --}}
        <section class="mb-8">
            <h2 class="section-title">رابعاً: المستندات المطلوبة</h2>

            <p class="text-sm text-slate-600 mb-4">
                أرفق المستندات المطلوبة بصيغة PDF أو صورة واضحة.
                الحد الأقصى 10 ملفات، وبحجم لا يتجاوز 5 ميجابايت للملف الواحد.
            </p>

            <input type="file"
                   name="documents[]"
                   multiple
                   accept=".pdf,.jpg,.jpeg,.png"
                   required
                   class="form-input">

            <p class="text-xs text-slate-500 mt-2">
                تأكد من وضوح المستندات وصحة الملفات قبل الإرسال.
            </p>
        </section>

        <div class="border-t border-slate-200 pt-6">
            <p class="text-sm text-slate-500 leading-7 mb-5">
                يرجى التأكد من صحة جميع البيانات والمستندات قبل إرسال الطلب.
                سيقوم موظف المسجل بمراجعة الطلب واتخاذ قرار القبول أو الرفض.
            </p>

            <button type="submit"
                    class="w-full md:w-auto px-10 py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold transition">
                إرسال طلب التقديم
            </button>
        </div>

    </form>

    <footer class="text-center text-xs text-slate-400 mt-8">
        جميع الحقوق محفوظة © جامعة العلوم الصحية - فرع ولاية نهر النيل
    </footer>

</div>

</body>
</html>
