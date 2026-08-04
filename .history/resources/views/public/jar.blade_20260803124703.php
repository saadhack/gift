<!DOCTYPE html>

<html dir="rtl" lang="ar"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>{{ $jar->title }} - Eternal Jar</title>

<!-- Preconnect for faster font loading -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;600&amp;family=Amiri&amp;display=swap" rel="stylesheet"/>
<!--
    تحسين: تم تثبيت محور الوزن (wght) على قيمة واحدة (400) بدل مدى كامل من 100 إلى 700.
    الأيقونات في هذه الصفحة تُستخدم دائمًا بنفس الوزن، فتحميل مدى وزن كامل كان يجعل حجم
    ملف الخط أكبر بدون أي فائدة بصرية فعلية. هذا يقلل حجم تحميل الخط ويحسّن LCP/TBT.
-->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@400,0..1&amp;display=swap" rel="stylesheet"/>
<!--
    ملاحظة أداء عامة (بدون تغيير فعلي هنا حفاظًا على البنية الحالية):
    Tailwind عبر CDN يقوم بتوليد كل الأنماط في المتصفح وقت التشغيل، وهو أبطأ من ملف
    CSS مُجمّع مسبقًا. للحصول على أقصى تحسين لاحقًا يُنصح بالانتقال لـ Tailwind CLI/Vite
    وتوليد ملف CSS ثابت بدل تحميل السكربت ديناميكيًا.
-->
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-secondary-container": "#6c0042",
                        "on-primary-container": "#7b444e",
                        "on-error": "#ffffff",
                        "tertiary": "#5c5d6e",
                        "surface-container-low": "#f5f3ef",
                        "surface-dim": "#dbdad6",
                        "on-background": "#1b1c1a",
                        "on-primary-fixed-variant": "#6b3741",
                        "inverse-on-surface": "#f2f0ed",
                        "inverse-surface": "#30312e",
                        "on-surface": "#1b1c1a",
                        "on-tertiary-fixed-variant": "#444655",
                        "on-secondary-fixed-variant": "#8c0058",
                        "tertiary-fixed": "#e1e1f5",
                        "on-primary": "#ffffff",
                        "surface-variant": "#e4e2de",
                        "secondary-container": "#fd68b3",
                        "on-tertiary-container": "#525363",
                        "primary-fixed-dim": "#fcb3be",
                        "secondary-fixed-dim": "#ffb0d0",
                        "surface-bright": "#fbf9f5",
                        "surface-container": "#efeeea",
                        "on-error-container": "#93000a",
                        "on-primary-fixed": "#360c17",
                        "surface-container-lowest": "#ffffff",
                        "secondary": "#ac2471",
                        "tertiary-fixed-dim": "#c5c5d8",
                        "surface": "#fbf9f5",
                        "on-tertiary": "#ffffff",
                        "primary-container": "#ffb6c1",
                        "surface-tint": "#874e58",
                        "on-tertiary-fixed": "#191b29",
                        "error-container": "#ffdad6",
                        "primary": "#874e58",
                        "surface-container-high": "#eae8e4",
                        "on-secondary-fixed": "#3d0024",
                        "outline": "#847375",
                        "error": "#ba1a1a",
                        "primary-fixed": "#ffd9de",
                        "secondary-fixed": "#ffd8e6",
                        "on-surface-variant": "#514345",
                        "surface-container-highest": "#e4e2de",
                        "tertiary-container": "#c7c8db",
                        "inverse-primary": "#fcb3be",
                        "on-secondary": "#ffffff",
                        "background": "#fbf9f5",
                        "outline-variant": "#d6c2c3"
                    },
                    fontFamily: {
                        "display-jar": ["Playfair Display", "serif"],
                        "body-md": ["Plus Jakarta Sans", "sans-serif"],
                        "arabic": ["Amiri", "serif"]
                    }
                }
            }
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-jar {
            position: relative;
            width: 280px;
            height: 380px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 40px 40px 60px 60px;
            box-shadow: inset 0 0 40px rgba(255, 255, 255, 0.3), 0 20px 50px rgba(0,0,0,0.1);
            overflow: hidden;
            /*
                تحسين: transition: all كان يجعل المتصفح يراقب كل خاصية CSS قابلة للتغيير
                على العنصر (حتى غير المستخدمة)، وهذا يزيد تكلفة حساب الأنماط.
                تم تحديد الخاصيتين الفعليتين المتغيرتين فقط (box-shadow و transform).
            */
            transition: box-shadow 0.35s ease, transform 0.35s ease;
            /* عزل هذا العنصر عن بقية الصفحة يقلل من إعادة حساب الـ layout/style للعناصر المجاورة */
            contain: layout style;
        }

        .jar-lid {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 140px;
            height: 30px;
            background: linear-gradient(to bottom, #f2f2f2, #d1d1d1);
            border-radius: 10px 10px 4px 4px;
            z-index: 10;
            border: 1px solid rgba(0,0,0,0.1);
        }

        .glass-jar::after {
            content: '';
            position: absolute;
            top: 10%;
            left: 15%;
            width: 20px;
            height: 70%;
            background: linear-gradient(to right, rgba(255,255,255,0.4), transparent);
            border-radius: 10px;
            pointer-events: none;
        }

        /*
            تحسين: لف تأثير الـ hover داخل @media (hover: hover) لأن أجهزة اللمس
            (الموبايل) لا تملك hover حقيقي، وبدون هذا الشرط بعض المتصفحات تُبقي حالة
            hover عالقة بعد اللمس مما يسبب إعادة رسم غير ضرورية على الموبايل.
        */
        @media (hover: hover) and (pointer: fine) {
            .jar-container:hover .glass-jar {
                box-shadow: inset 0 0 40px rgba(255, 255, 255, 0.45), 0 0 24px rgba(255, 182, 193, 0.35);
                transform: translateY(-5px);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }

        .paper {
            position: absolute;
            width: 25px;
            height: 15px;
            border-radius: 3px;
            opacity: 0.8;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
            animation: float 4s ease-in-out infinite;
            will-change: transform;
        }

        /*
            تحسين للموبايل: نُبقي على نفس شكل "الجرة الممتلئة" لكن نعرض 12 ورقة كحد
            أقصى بدل حتى 20 على الشاشات الصغيرة. هذا يقلل عدد الطبقات المتحركة (GPU
            layers) وعدد الرسومات المتزامنة على أجهزة أضعف بدون أي فرق بصري ملحوظ.
        */
        @media (max-width: 640px) {
            .paper:nth-child(n+13) {
                display: none;
            }
        }

        @keyframes swirl {
            0% { transform: translate(0, 0) rotate(0); }
            25% { transform: translate(50px, -100px) rotate(90deg); }
            50% { transform: translate(-50px, -200px) rotate(180deg); }
            75% { transform: translate(30px, -300px) rotate(270deg); }
            100% { transform: translate(0, -500px) rotate(360deg) scale(2); }
        }

        .swirl-animation {
            animation: swirl 1.2s cubic-bezier(0.45, 0.05, 0.55, 0.95) forwards !important;
            z-index: 50;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px) rotate(-1deg); }
            75% { transform: translateX(8px) rotate(1deg); }
        }

        .shake-jar {
            animation: shake 0.1s infinite;
        }

        .parchment-modal {
            background: #fdf5e6;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2' stitchTiles='stitch'/></filter><rect width='100%25' height='100%25' filter='url(%23n)' opacity='0.05'/></svg>");
            /* تحسين: تقليل نصف قطر ظل الـ inset من 100px إلى 60px يقلل تكلفة الرسم بشكل ملحوظ على الشاشات الكبيرة مع بقاء نفس الإحساس البصري تقريبًا */
            box-shadow: 0 0 30px rgba(0,0,0,0.28), inset 0 0 60px rgba(139, 69, 19, 0.1);
            border: 1px solid #d2b48c;
            position: relative;
            contain: layout style;
        }

        .parchment-modal::before, .parchment-modal::after {
            content: "";
            position: absolute;
            height: 10px;
            width: 100%;
            left: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.05), transparent);
        }

        .parchment-modal::before { top: 0; }
        .parchment-modal::after { bottom: 0; transform: rotate(180deg); }

        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            transform: scale(0);
            animation: ripple-effect 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple-effect {
            to { transform: scale(4); opacity: 0; }
        }

        /*
            تحسين رئيسي: استبدلنا خلفية WebGL/Shader (التي كانت ترسم كل بكسل في كل
            إطار 60 مرة/ثانية بشكل مستمر حتى بدون أي حركة من المستخدم) بخلفية CSS
            خفيفة تعتمد فقط على transform (بدون top/left/width/height). النتيجة نفس
            الإحساس البصري بألوان وردية/بنفسجية متحركة وناعمة، لكن بتكلفة معالج/GPU
            أقل بشكل كبير لأن المتصفح يحرك 3 عناصر جاهزة على الـ Compositor فقط بدل
            تنفيذ حسابات رياضية (sin/cos/pow) لكل بكسل في كل إطار.
        */
        .ambient-bg {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .bg-blob {
            position: absolute;
            width: 60vmax;
            height: 60vmax;
            border-radius: 9999px;
            filter: blur(60px);
            will-change: transform;
            animation: blobFloat ease-in-out infinite;
        }

        .blob-1 {
            top: -15%;
            left: -15%;
            background: radial-gradient(circle, rgba(255,182,193,0.55), transparent 70%);
            animation-duration: 22s;
        }

        .blob-2 {
            bottom: -20%;
            right: -15%;
            background: radial-gradient(circle, rgba(230,230,255,0.55), transparent 70%);
            animation-duration: 26s;
            animation-delay: -8s;
        }

        .blob-3 {
            top: 25%;
            right: 15%;
            width: 45vmax;
            height: 45vmax;
            background: radial-gradient(circle, rgba(255,105,180,0.4), transparent 70%);
            animation-duration: 18s;
            animation-delay: -4s;
        }

        @keyframes blobFloat {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(6%, -8%, 0) scale(1.12); }
        }

        /* تحسين: احترام إعداد "تقليل الحركة" في النظام وإيقاف كل الأنيميشن الثقيلة عند تفعيله */
        @media (prefers-reduced-motion: reduce) {
            .paper, .shake-jar, .swirl-animation, .animate-pulse, .animate-bounce, .bg-blob {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md overflow-hidden min-h-screen">
<!--
    الخلفية المتحركة: تم استبدال canvas/WebGL بخلفية CSS خفيفة (انظر التعليق أعلاه
    في قسم .ambient-bg). aria-hidden لأنها زخرفية بحتة ولا تحمل أي معنى للمستخدم.
-->
<div class="fixed inset-0 w-full h-full -z-10 bg-gradient-to-br from-rose-100 via-purple-50 to-pink-100" aria-hidden="true">
<div class="ambient-bg">
<div class="bg-blob blob-1"></div>
<div class="bg-blob blob-2"></div>
<div class="bg-blob blob-3"></div>
</div>
</div>
<!-- Top App Bar -->
<!-- تحسين: backdrop-blur-xl (24px) خُفّض إلى backdrop-blur-md (12px) — شريط ثابت (fixed) يعاد حساب الطبقة الضبابية خلفه باستمرار أثناء التمرير، فتقليل نصف القطر يقلل تكلفة ذلك بشكل مباشر -->
{{-- <header class="fixed top-0 w-full z-50 bg-surface/30 backdrop-blur-md border-b border-on-primary-container/10 flex justify-between items-center px-gutter py-4" style="contain: layout style;">
<div class="font-display-jar text-headline-md text-primary">{{ $jar->product_name ?? 'Eternal Jar' }}</div>
<div class="flex gap-4">
<span class="material-symbols-outlined text-primary cursor-pointer hover:scale-110 transition-transform" role="button" tabindex="0" aria-label="المفضلة">favorite</span>
<span class="material-symbols-outlined text-primary cursor-pointer hover:scale-110 transition-transform" role="button" tabindex="0" aria-label="الإعدادات">settings</span>
</div>
</header> --}}
<main class="relative z-10 flex flex-col items-center justify-center min-h-screen pt-20 pb-24 px-4">
<!-- Hero Section -->
<div class="text-center mb-10 space-y-2">
<h1 class="font-display-jar text-display-jar-mobile md:text-display-jar text-primary-fixed-dim drop-shadow-sm">
                {{ $jar->title }}
            </h1>
<div class="flex items-center justify-center gap-4 text-on-surface-variant/80 font-arabic text-xl">
<span>من: <span class="font-bold text-primary">{{ $jar->user->name ?? 'مجهول' }}</span></span>
<span class="text-outline-variant">|</span>
<span>إلى: <span class="font-bold text-primary">{{ $jar->receiver_name }}</span></span>
</div>
</div>
<!-- Progress Counter -->
<div class="w-full max-w-xs mb-8">
<div class="flex justify-between text-label-caps text-on-surface-variant mb-2">
<span>الرسائل المتبقية</span>
<span>{{ $remaining }} رسالة</span>
</div>
<div class="h-1.5 w-full bg-surface-container rounded-full overflow-hidden">
    @php
        $totalMessages = max(1, $jar->total_messages ?? 40);
        $progressScale = min(1, max(0, $remaining / $totalMessages));
    @endphp
    {{--
        تحسين مهم: الشريط كان يتحرك عبر تغيير width، وهذا يجبر المتصفح على إعادة
        حساب الـ layout (reflow) في كل مرة تتغير فيها القيمة. تم استبداله بعنصر
        بعرض ثابت 100% يتم تصغيره عبر transform: scaleX()، وهي خاصية تُحرَّك على
        الـ Compositor فقط (GPU) بدون أي reflow أو repaint للعناصر المحيطة —
        نفس الشكل والحركة تمامًا لكن بتكلفة أقل بكثير.
    --}}
<div class="h-full w-full bg-primary origin-left transition-transform duration-1000 ease-out" style="transform: scaleX({{ $progressScale }});"></div>
</div>
</div>
<!-- The Jar -->
<div class="jar-container relative group">
<div class="glass-jar flex items-end justify-center pb-8 px-4" id="mainJar">
<div class="jar-lid"></div>

                @if(session('empty') || $remaining == 0)
                    <!-- Empty State -->
<div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center">
<span class="material-symbols-outlined text-primary/40 text-6xl mb-4">auto_awesome</span>
<p class="font-arabic text-lg text-on-surface-variant leading-relaxed">
                            لقد فتحت جميع الرسائل الموجودة داخل هذا البرطمان ❤️
                        </p>
</div>
                @else
                    <!-- Papers Container -->
<div class="relative w-full h-full" id="papersStack" style="contain: layout style;">
                        @for($i = 0; $i < min($remaining, 20); $i++)
                            @php
                                $colors = ['bg-primary-container', 'bg-secondary-container', 'bg-tertiary-container', 'bg-secondary-fixed', 'bg-primary-fixed'];
                                $randomColor = $colors[array_rand($colors)];
                                $left = rand(10, 80);
                                $bottom = rand(5, 60);
                                $rot = rand(-45, 45);
                                $delay = rand(0, 4000) / 1000;
                            @endphp
                            <div class="paper {{ $randomColor }}" style="left: {{ $left }}%; bottom: {{ $bottom }}%; transform: rotate({{ $rot }}deg); animation-delay: {{ $delay }}s;">
</div>
                        @endfor
                    </div>
                @endif
            </div>
<!-- Sparkle Accents -->
<div class="absolute -top-4 -right-4 animate-pulse">
<span class="material-symbols-outlined text-secondary text-3xl" style="font-variation-settings: 'FILL' 1;">arrow_back_ios_new</span>
</div>
<div class="absolute -bottom-2 -left-6 animate-bounce delay-700">
<span class="material-symbols-outlined text-primary-container text-2xl" style="font-variation-settings: 'FILL' 1;">favorite</span>
</div>
</div>
<!-- Action Button -->
<div class="mt-12">
            @if(!session('empty') && $remaining > 0)
                <form action="{{ route('jar.draw', $jar->share_token) }}" id="drawForm" method="POST">
                    @csrf
                    {{-- تحسين: transition-all كان يراقب كل خاصية CSS قابلة للتحويل على الزر؛ تم تحديد الخصائص الثلاث الفعلية فقط (background-color, box-shadow, transform) --}}
                    <button class="relative overflow-hidden group px-12 py-5 bg-primary/20 backdrop-blur-md border border-white/30 rounded-full text-primary font-bold text-xl transition-[background-color,box-shadow,transform] duration-300 ease-out hover:bg-primary/30 active:scale-95 shadow-xl hover:shadow-primary/20 disabled:opacity-50 disabled:cursor-not-allowed" id="drawBtn" type="button">
<span class="relative z-10 flex items-center gap-3">
                            إفتح رسالة
                            <span class="material-symbols-outlined">auto_stories</span>
</span>
</button>
</form>
            @else
                <button class="px-12 py-5 bg-surface-container text-on-surface-variant/50 rounded-full font-bold text-xl cursor-not-allowed" disabled="">
                    برطمان ممتلئ بالذكريات
                </button>
            @endif
        </div>
</main>
<!-- Message Modal (Old Parchment Style) -->
    @if(session('message'))
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/40 backdrop-blur-sm transition-opacity duration-500" id="messageModal">
    {{-- تحسين: أزلنا transition-all duration-700 من هنا لأنه لم يكن يفعّل أي تحويل فعلي (لا يوجد أي كود يغيّر scale/rotate هذا العنصر بعد التحميل)، فكان مجرد CSS غير مستخدم --}}
<div class="parchment-modal w-full max-w-lg p-10 md:p-16 rounded-sm shadow-2xl scale-100 rotate-1">
<div class="absolute top-4 right-4">
<button class="text-on-surface-variant hover:text-primary transition-colors" onclick="closeModal()" aria-label="إغلاق">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<div class="text-center space-y-6">
<div class="flex justify-center mb-4">
<span class="material-symbols-outlined text-primary text-4xl">favorite</span>
</div>
<p class="font-arabic text-2xl md:text-3xl text-on-surface leading-loose text-right whitespace-pre-line">
                    {{ session('message')->content ?? '' }}
                </p>
<div class="pt-8 flex flex-col items-center">
<div class="w-16 h-px bg-primary/30 mb-4"></div>
<p class="font-display-jar text-lg text-primary italic">مع كل الحب، {{ $jar->user->name ?? 'مجهول' }}</p>
</div>
</div>
</div>
</div>
    @endif

    <!-- Bottom Nav Bar (Top-level destination shell) -->
    <!-- تحسين: backdrop-blur-2xl (40px) خُفّض إلى backdrop-blur-lg (16px) لنفس سبب الهيدر — عنصر fixed دائم الظهور فوق محتوى متحرك خلفه -->
{{-- <nav class="fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 pb-safe-area pt-2 bg-surface/40 backdrop-blur-lg border-t border-white/20" style="contain: layout style;">
<a class="flex flex-col items-center justify-center text-on-surface-variant/80 p-3 hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined">home</span>
<span class="text-label-caps mt-1">الرئيسية</span>
</a>
<a class="flex flex-col items-center justify-center bg-secondary-container/50 text-on-secondary-container rounded-full p-3 scale-110" href="#">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
<span class="text-label-caps mt-1">الجرة</span>
</a>
<a class="flex flex-col items-center justify-center text-on-surface-variant/80 p-3 hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined">auto_stories</span>
<span class="text-label-caps mt-1">المعرض</span>
</a>
<a class="flex flex-col items-center justify-center text-on-surface-variant/80 p-3 hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined">person</span>
<span class="text-label-caps mt-1">حسابي</span>
</a>
</nav> --}}
<script>
        // تحسين: تخزين كل عناصر DOM المستخدمة مرة واحدة فقط عند التحميل (كان كذلك مسبقًا) — لا استعلامات متكررة داخل معالج الحدث
        document.addEventListener('DOMContentLoaded', () => {
            const drawBtn = document.getElementById('drawBtn');
            const mainJar = document.getElementById('mainJar');
            const papers = document.querySelectorAll('.paper');
            const drawForm = document.getElementById('drawForm');

            if (drawBtn) {
                drawBtn.addEventListener('click', function(e) {
                    if (drawBtn.disabled) return;
                    drawBtn.disabled = true;

                    const rect = this.getBoundingClientRect();
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple');
                    this.appendChild(ripple);
                    ripple.style.left = `${e.clientX - rect.left}px`;
                    ripple.style.top = `${e.clientY - rect.top}px`;
                    setTimeout(() => ripple.remove(), 600);

                    mainJar.classList.add('shake-jar');

                    if (papers.length) {
                        const luckyPaper = papers[Math.floor(Math.random() * papers.length)];
                        luckyPaper.classList.add('swirl-animation');
                    }

                    setTimeout(() => {
                        drawForm.submit();
                    }, 1200);
                });
            }
        });

        function closeModal() {
            const modal = document.getElementById('messageModal');
            if (modal) {
                modal.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => modal.remove(), 500);
            }
        }

        window.onclick = function(event) {
            const modal = document.getElementById('messageModal');
            if (modal && event.target == modal) {
                closeModal();
            }
        }
    </script>
</body></html>