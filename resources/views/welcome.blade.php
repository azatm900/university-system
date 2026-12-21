@php
    $settings = app(\App\Services\SettingsService::class);

    $locale = app()->getLocale();

    $universityName = $locale === 'en'
        ? $settings->get('app.name_en', 'University of Health Sciences')
        : $settings->get('app.name', 'جامعة العلوم الصحية');

    $logo = $settings->get('app.logo');

    $logoUrl = $logo
        ? asset('storage/' . $logo)
        : asset('images/logo.png');
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#4b0600">
    <meta name="description" content="الموقع الرسمي لجامعة العلوم الصحية - SDG">
    <title>جامعة العلوم الصحية | SDG</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand: #4b0600;
            --accent: #ff750f;
            --ink: #242424;
            --muted: #707070;
            --surface: #ffffff;
            --soft: #f8f6f4;
        }

        * { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            margin: 0;
            font-family: 'Cairo', Tahoma, sans-serif;
            color: var(--ink);
            background: var(--surface);
        }

        a { text-decoration: none; }

        .container {
            width: min(1160px, calc(100% - 40px));
            margin-inline: auto;
        }

        .topbar {
            background: var(--brand);
            color: white;
            padding: 9px 0;
            font-size: 13px;
        }

        .topbar-inner {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #eee;
        }

        .nav-inner {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--brand);
            min-width: 0;
        }

        .brand img {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 800;
            line-height: 1.6;
        }

        .brand-name small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            font-weight: 600;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: #444;
            font-size: 14px;
            font-weight: 600;
            transition: color .2s;
        }

        .nav-links a:hover { color: var(--accent); }

        .nav-cta, .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            border-radius: 8px;
            background: var(--brand);
            color: white !important;
            font-weight: 700;
            transition: transform .2s, background .2s;
        }

        .nav-cta:hover, .primary-btn:hover {
            background: #650900;
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            border: 0;
            background: transparent;
            color: var(--brand);
            font-size: 27px;
            cursor: pointer;
        }

        .hero {
            position: relative;
            overflow: hidden;
            background: var(--soft);
            padding: 95px 0 90px;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 70px solid rgba(255,117,15,.07);
            border-radius: 50%;
            left: -180px;
            top: -170px;
        }

        .hero-grid {
            position: relative;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 55px;
        }

        .eyebrow {
            display: inline-block;
            color: var(--brand);
            background: #f0e5e2;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 54px);
            line-height: 1.45;
            color: var(--brand);
            margin: 0 0 20px;
            font-weight: 900;
        }

        .hero h1 span { color: var(--accent); }

        .hero p {
            color: #666;
            line-height: 2.1;
            font-size: 16px;
            max-width: 570px;
            margin: 0 0 30px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .secondary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            border: 1px solid #d8c8c4;
            border-radius: 8px;
            color: var(--brand);
            font-weight: 700;
            transition: .2s;
        }

        .secondary-btn:hover {
            background: white;
            border-color: var(--brand);
        }

        .hero-visual {
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .hero-logo {
            width: min(300px, 75%);
            aspect-ratio: 1;
            border-radius: 50%;
            background: white;
            box-shadow: 0 25px 70px rgba(75,6,0,.12);
            display: grid;
            place-items: center;
            padding: 35px;
        }

        .hero-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .hero-note {
            position: absolute;
            bottom: 20px;
            right: 0;
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
            color: var(--brand);
            font-weight: 700;
            font-size: 13px;
        }

        section { padding: 85px 0; }

        .section-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 45px;
        }

        .section-heading span {
            color: var(--accent);
            font-weight: 800;
            font-size: 13px;
        }

        .section-heading h2 {
            color: var(--brand);
            font-size: clamp(25px, 4vw, 35px);
            margin: 10px 0;
            font-weight: 900;
        }

        .section-heading p {
            color: var(--muted);
            line-height: 2;
            margin: 0;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-content h3 {
            color: var(--brand);
            font-size: 25px;
            margin-top: 0;
        }

        .about-content p {
            color: #666;
            line-height: 2.2;
        }

        .about-mark {
            min-height: 290px;
            border-radius: 18px;
            background: var(--soft);
            display: grid;
            place-items: center;
            padding: 35px;
        }

        .about-mark img {
            width: min(230px, 80%);
            height: 230px;
            object-fit: contain;
        }

        .programs { background: var(--soft); }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .info-card {
            background: white;
            border: 1px solid #eee;
            border-radius: 14px;
            padding: 28px;
            transition: transform .25s, box-shadow .25s;
        }

        .info-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 35px rgba(0,0,0,.07);
        }

        .card-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #f8e9e4;
            color: var(--brand);
            font-size: 24px;
            margin-bottom: 18px;
        }

        .info-card h3 {
            color: var(--brand);
            font-size: 19px;
            margin: 0 0 12px;
        }

        .info-card p {
            color: var(--muted);
            line-height: 2;
            font-size: 14px;
            margin: 0;
        }

        .admission {
            background: var(--brand);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .admission h2 {
            font-size: clamp(26px, 4vw, 38px);
            margin: 0 0 15px;
        }

        .admission p {
            color: #f0deda;
            line-height: 2;
            max-width: 650px;
            margin: 0 auto 25px;
        }

        .admission .primary-btn {
            background: var(--accent);
            color: white;
        }

        .admission .primary-btn:hover { background: #e96500; }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .service-card {
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 25px;
        }

        .service-card h3 {
            color: var(--brand);
            margin: 0 0 10px;
        }

        .service-card p {
            color: var(--muted);
            line-height: 1.9;
            font-size: 14px;
        }

        .contact {
            background: var(--soft);
        }

        .contact-box {
            max-width: 750px;
            margin: auto;
            background: white;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 35px;
            text-align: center;
        }

        .contact-box p {
            color: var(--muted);
            line-height: 2;
        }

        footer {
            background: #270400;
            color: white;
            padding: 35px 0;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        footer p {
            margin: 0;
            color: #e6d8d5;
            font-size: 13px;
        }

        footer a { color: white; }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity .65s ease, transform .65s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 900px) {
            .nav-links {
                gap: 13px;
            }

            .hero-grid { gap: 20px; }

            .cards-grid, .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 720px) {
            .topbar-inner { justify-content: center; }

            .nav-inner { min-height: 72px; }

            .menu-toggle { display: block; }

            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                right: 0;
                left: 0;
                background: white;
                padding: 18px 22px 24px;
                border-bottom: 1px solid #eee;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
            }

            .nav-links.open { display: flex; }

            .nav-links a {
                padding: 13px 5px;
                border-bottom: 1px solid #f2f2f2;
            }

            .nav-cta { margin-top: 12px; }

            .hero { padding: 65px 0; }

            .hero-grid, .about-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero p { margin-inline: auto; }

            .hero-actions { justify-content: center; }

            .hero-visual { min-height: 280px; }

            .hero-note { right: 5%; }

            section { padding: 65px 0; }

            .cards-grid, .services-grid {
                grid-template-columns: 1fr;
            }

            .about-content { text-align: center; }

            .contact-box { padding: 25px 18px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        <div class="container topbar-inner">
            <span>جامعة العلوم الصحية – SDG</span>
            <span>بوابتكم نحو التعليم والتميز الأكاديمي</span>
        </div>
    </div>

    <header class="navbar">
        <div class="container nav-inner">
            <a href="#home" class="brand">
                <img src="{{ $logoUrl }}" alt="{{ $universityName }}">
                <div class="brand-name">
                    جامعة العلوم الصحية
                    <small>University of Health Sciences</small>
                </div>
            </a>

            <button class="menu-toggle" id="menuToggle"
                    aria-label="فتح القائمة" aria-expanded="false">☰</button>

            <nav class="nav-links" id="navLinks">
                <a href="#home">الرئيسية</a>
                <a href="#about">عن الجامعة</a>
                <a href="#programs">البرامج الأكاديمية</a>
                <a href="#services">الخدمات</a>
                <a href="#contact">اتصل بنا</a>
                <a href="{{ route('admissions.create') }}" class="nav-cta">التقديم الإلكتروني</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="container hero-grid">
                <div class="reveal">
                    <span class="eyebrow">مرحباً بكم في جامعة العلوم الصحية</span>
                    <h1>
                        نصنع المعرفة،<br>
                        ونبني <span>مستقبل الصحة</span>
                    </h1>
                    <p>
                        بوابتكم للتعرف على الجامعة وبرامجها الأكاديمية،
                        واكتشاف فرص التعليم والتأهيل في مجال العلوم الصحية.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('admissions.create') }}" class="primary-btn">
                            ابدأ التقديم الآن
                        </a>
                        <a href="#about" class="secondary-btn">اكتشف الجامعة</a>
                    </div>
                </div>

                <div class="hero-visual reveal">
                    <div class="hero-logo">
                        <img src="{{ $logoUrl }}" alt="{{ $universityName }}">
                    </div>
                    <div class="hero-note">جامعة العلوم الصحية – SDG</div>
                </div>
            </div>
        </section>

        <section id="about">
            <div class="container">
                <div class="section-heading reveal">
                    <span>تعرف علينا</span>
                    <h2>عن الجامعة</h2>
                    <p>مساحة للتعريف بالجامعة ورسالتها ومجالات اهتمامها الأكاديمي.</p>
                </div>

                <div class="about-grid">
                    <div class="about-content reveal">
                        <h3>جامعة العلوم الصحية</h3>
                        <p>
                            تسعى الجامعة إلى تقديم بيئة تعليمية وأكاديمية
                            تهتم بالمعرفة والتأهيل في مجالات العلوم الصحية،
                            وتعمل على دعم مسيرة الطلاب العلمية وتطوير قدراتهم.
                        </p>
                        <p>
                            يمكنكم من خلال هذه البوابة التعرف على البرامج
                            الأكاديمية ومتابعة معلومات القبول والتقديم
                            والخدمات الجامعية.
                        </p>
                    </div>

                    <div class="about-mark reveal">
                        <img src="{{ $logoUrl }}" alt="{{ $universityName }}">
                    </div>
                </div>
            </div>
        </section>

        <section class="programs" id="programs">
            <div class="container">
                <div class="section-heading reveal">
                    <span>مسيرتك الأكاديمية</span>
                    <h2>البرامج الأكاديمية</h2>
                    <p>
                        تعرف على البرامج الأكاديمية المتاحة بالجامعة
                        واختر البرنامج المناسب لمسيرتك التعليمية.
                    </p>
                </div>

                <div class="cards-grid">
                    <article class="info-card reveal">
                        <div class="card-icon">✚</div>
                        <h3>البرامج الصحية</h3>
                        <p>برامج أكاديمية في مجالات العلوم الصحية والتخصصات المرتبطة بها.</p>
                    </article>

                    <article class="info-card reveal">
                        <div class="card-icon">▤</div>
                        <h3>الخطة الدراسية</h3>
                        <p>معلومات أكاديمية تساعد الطالب على التعرف على مسيرته الدراسية.</p>
                    </article>

                    <article class="info-card reveal">
                        <div class="card-icon">◎</div>
                        <h3>القبول والتسجيل</h3>
                        <p>تعرف على إجراءات التقديم ومراحل متابعة طلب الالتحاق بالجامعة.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="admission" id="admission">
            <div class="container reveal">
                <h2>ابدأ رحلتك الأكاديمية معنا</h2>
                <p>
                    يمكنك تقديم طلب الالتحاق بالجامعة إلكترونياً
                    من خلال استمارة التقديم الرسمية.
                </p>
                <a href="{{ route('admissions.create') }}" class="primary-btn">
                    الانتقال إلى استمارة التقديم
                </a>
            </div>
        </section>

        <section id="services">
            <div class="container">
                <div class="section-heading reveal">
                    <span>بوابتك الجامعية</span>
                    <h2>الخدمات الجامعية</h2>
                    <p>الوصول إلى الخدمات والمعلومات التي يحتاجها الطلاب والزوار.</p>
                </div>

                <div class="services-grid">
                    <div class="service-card reveal">
                        <h3>التقديم الإلكتروني</h3>
                        <p>إرسال طلب الالتحاق بالجامعة ومتابعة إجراءات التقديم.</p>
                    </div>

                    <div class="service-card reveal">
                        <h3>المعلومات الأكاديمية</h3>
                        <p>التعرف على البرامج واللوائح والمعلومات الأكاديمية.</p>
                    </div>

                    <div class="service-card reveal">
                        <h3>الخدمات الطلابية</h3>
                        <p>الوصول إلى المعلومات والخدمات المخصصة لطلاب الجامعة.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact" id="contact">
            <div class="container">
                <div class="section-heading reveal">
                    <span>نحن هنا لمساعدتك</span>
                    <h2>اتصل بنا</h2>
                    <p>يسعدنا استقبال استفساراتكم حول الجامعة وبرامجها الأكاديمية.</p>
                </div>

                <div class="contact-box reveal">
                    <h3>جامعة العلوم الصحية – SDG</h3>
                    <p>
                        للاستفسار عن التقديم والبرامج الأكاديمية،
                        يرجى التواصل مع إدارة الجامعة عبر قنوات الاتصال الرسمية.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-inner">
            <p>© {{ date('Y') }} جامعة العلوم الصحية – SDG. جميع الحقوق محفوظة.</p>
            <a href="#home">العودة إلى الأعلى ↑</a>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        menuToggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', isOpen);
            menuToggle.textContent = isOpen ? '×' : '☰';
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.textContent = '☰';
            });
        });

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(element => {
            observer.observe(element);
        });
    </script>

</body>
</html>
