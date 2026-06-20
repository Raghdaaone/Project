<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دوانا</title>
    <!-- تضمين مكتبة Tailwind CSS لتوفير الألوان والتحكم المرن -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- أيقونات FontAwesome للدعم البصري الاحترافي -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandBlue: '#0a96d6ff',   
                        brandSky: '#38bdf8',     
                        brandLightSky: '#e0f2fe',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        body { font-family: 'Cairo', sans-serif; }
        .dropdown:hover .dropdown-menu { display: block; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- شريط التنقل العلوي (Navbar) -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- جهة اليمين: الشعار والإسم المطور (دوانا) -->
                <div class="flex items-center gap-3">
                    <!-- أيقونة كبسولة الدواء مستوحاة من images.jpeg بتصميم هندسي احترافي -->
                <img src="{{ asset('images/image copy.png') }}" alt="شعار دوانا" class="w-12 h-12 rounded-xl object-cover shadow-md border border-gray-100">                 
               <span class="text-2xl font-bold text-brandBlue tracking-wide">دوانا</span>
                </div>

                <!-- المنتصف: روابط التنقل المطلوبة فقط -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#hero" class="text-brandBlue font-semibold border-b-2 border-brandBlue pb-1 transition">الرئيسية</a>
                    <a href="#about" class="text-gray-600 hover:text-brandBlue font-medium transition">من نحن</a>
                    
                    <!-- قائمة خدماتنا المنسدلة المتطورة -->
                    <div class="relative dropdown py-4">
                        <button class="text-gray-600 hover:text-brandBlue font-medium flex items-center gap-1 focus:outline-none">
                            خدماتنا
                            <i class="fa-solid fa-chevron-down text-xs transition-transform mt-1"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 hidden dropdown-menu transition-all duration-300">
                            <ul class="py-2">
                                <li>
                                    <a href="#services" class="flex items-center gap-3 px-4 py-3 hover:bg-brandLightSky text-gray-700 hover:text-brandBlue transition">
                                        <i class="fa-solid fa-file-medical text-brandSky text-lg"></i>
                                        <span>خدمة السجل الطبي</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#services" class="flex items-center gap-3 px-4 py-3 hover:bg-brandLightSky text-gray-700 hover:text-brandBlue transition">
                                        <i class="fa-solid fa-robot text-brandSky text-lg"></i>
                                        <span>المساعد الذكي (شات بوت الطبي)</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#services" class="flex items-center gap-3 px-4 py-3 hover:bg-brandLightSky text-gray-700 hover:text-brandBlue transition">
                                        <i class="fa-solid fa-hospital text-brandSky text-lg"></i>
                                        <span>الوصول للمستشفيات</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- جهة اليسار: زر تسجيل الدخول المتطور -->
              <!-- جهة اليسار: رابط نصي لتسجيل الدخول يتغير لونه عند الضغط والتمرير -->
<div>
    @auth
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="text-brandBlue hover:text-blue-700 font-bold text-base transition-colors flex items-center gap-1.5">
                <span>الذهاب للوحة التحكم</span> <i class="fa-solid fa-arrow-left"></i>
            </a>
        @else
            <a href="{{ route('patient.medical-record.show') }}" class="text-brandBlue hover:text-blue-700 font-bold text-base transition-colors flex items-center gap-1.5">
                <span>ملفي الطبي</span> <i class="fa-solid fa-arrow-left"></i>
            </a>
        @endif
    @else
        <button onclick="toggleModal('login-modal')" class="text-gray-600 hover:text-brandBlue font-bold text-base transition-colors duration-300 relative group flex items-center gap-1.5">
            <span>تسجيل الدخول</span>
            <span class="absolute bottom-0 right-0 w-0 h-0.5 bg-brandBlue transition-all duration-300 group-hover:w-full"></span>
        </button>
    @endauth
</div>

            </div>
        </div>
    </nav>

    <!-- قـسـم الـواجهة الرئيسية (Hero Section) -->
<section id="hero" class="relative py-24 lg:py-36 overflow-hidden bg-cover bg-center bg-no-repeat" style="background-image: url('/images/image.png');">
        
        <div class="absolute inset-0 bg-blue-950/50 z-0"></div>

        <div class="absolute right-0 top-12 w-96 h-96 bg-brandSky/20 rounded-full blur-3xl z-0 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl text-right space-y-6 relative">
                
                <span class="inline-block bg-white/0 text-brandSky px-0 py-0 rounded-full font-semibold text-xs backdrop-blur-md border border-white/0 shadow-sm">
                </span>
                
                <h1 class="text-4xl lg:text-5xl font-extrabold text-white leading-tight drop-shadow-md">
                    منصة <span class="text-brandSky drop-shadow-[0_0_15px_rgba(56,189,248,0.5)]">دوانا</span> لخدمات الرعاية الصحية المتقدمة
                </h1>
                
                <p class="text-lg text-gray-100 leading-relaxed max-w-2xl drop-shadow-sm">
منصة ذكية تجمع بين التوصية الدوائية، وإدارة السجلات الطبية الرقمية، والتوجيه الصحي الذكي، لتوفير تجربة صحية أكثر دقة وأمانًا للمستخدم                 </p>
                
                <div class="pt-4 flex flex-wrap gap-4">
                   <button onclick="toggleModal('login-modal', 'register')" class="bg-brandBlue text-white px-6 py-2.5 rounded-xl font-medium hover:bg-blue-800 transition shadow-lg shadow-blue-200/50 flex items-center gap-2">
                        سجل الآن في المنصة
                    </button>
                   
                </div>
            </div>
        </div>
    </section>

    <!-- قـسـم مـن نـحـن (About Section) - تصميم احترافي وممتاز -->
    <section id="about" class="py-24 bg-white border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 class="text-3xl font-bold text-gray-900">نبذة تعريفية عن نظامنا</h2>
                <div class="w-24 h-1 bg-brandSky mx-auto rounded-full"></div>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- المحتوى النصي الاحترافي لتوضيح الرؤية والرسالة والأهداف -->
                <div class="space-y-8">
                    <div class="border-r-4 border-brandBlue pr-4">
                        <h3 class="text-2xl font-bold text-brandBlue mb-3">من نحن؟</h3>
                        <p class="text-gray-600 leading-relaxed">
                             <strong>"دوانا"</strong> هي منصة صحية ذكية تهدف إلى تطوير تجربة الرعاية الصحية من خلال توظيف الذكاء الاصطناعي في تحليل البيانات الطبية، وإدارة السجلات الصحية الرقمية، وتقديم توصيات دوائية مبنية على مصادر طبية موثوقة..
                        </p>
                    </div>

                 

                <!-- الجانب الإستعراضي التوضيحي لهيكل العمل الجمالي -->
                <div class="bg-gradient-to-tr from-brandBlue to-brandSky p-1 rounded-3xl shadow-xl">
                    <div class="bg-white p-8 rounded-[22px] space-y-6">
                        <h4 class="font-bold text-gray-900 text-lg">لماذا يختار المستخدمون منصة "دوانا"؟</h4>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-circle-check text-emerald-500 text-lg mt-0.5"></i>
                                <div>
                                    <h5 class="font-semibold text-gray-800 text-sm">سرية وتكامل الملف الطبي</h5>
                                    <p class="text-xs text-gray-500">   متابعة دقيقة لتاريخك الطبي وأدويتك وحالتك الصحية ضمن منصة موحدة وآمنة.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-circle-check text-emerald-500 text-lg mt-0.5"></i>
                                <div>
                                    <h5 class="font-semibold text-gray-800 text-sm">ذكاء اصطناعي تفاعلي</h5>
                                    <p class="text-xs text-gray-500">نظام رد آلي ذكي ومتطور للإجابة الشاملة على استفساراتك الطبية.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قـسـم خـدمـاتـنـا (Services Section) -->
    <section id="services" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 class="text-3xl font-bold text-gray-900">الخدمات الإلكترونية </h2>
                <div class="w-24 h-1 bg-brandSky mx-auto rounded-full"></div>
                <p class="text-gray-500 font-medium">باقة من الخدمات الطبية المصممة خصيصاً لتلبية احتياجاتك بكفاءة</p>
            </div>

            <!-- شبكة عرض الخدمات المتطورة والمطابقة لطلباتك -->
            <div class="grid md:grid-cols-3 gap-8">
                
                <!-- الخدمة الأولى: السجل الطبي -->
                <div class="bg-white p-8 rounded-2xl shadow-md border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group">
                    <div class="w-14 h-14 bg-brandLightSky text-brandBlue flex items-center justify-center text-2xl rounded-2xl mb-6 group-hover:bg-brandBlue group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-notes-medical"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">خدمة السجل الطبي الرقمي</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">
        ملف صحي يتيح للمستخدم حفظ وتنظيم تاريخه المرضي، والأدوية المستخدمة، والتقارير الطبية في مكان واحد، مما يسهل متابعة حالته الصحية     ..
                    </p>
                    <a href="#" class="text-brandBlue font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">إبدأ الخدمة <i class="fa-solid fa-arrow-left"></i></a>
                </div>

                <!-- الخدمة الثانية: شات بوت الطبي بطريقة مفهومة وواضحة جداً للمستخدم -->
                <div class="bg-white p-8 rounded-2xl shadow-md border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl rounded-2xl mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-comment-medical"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">المساعد الذكي (شات بوت الطبي)</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">
                        مساعدك الطبي الفوري المدعوم بالذكاء الاصطناعي للإجابة على استفساراتك العامة، توجيهك للتخصص الطبي المناسب بناءً على الأعراض الشائعة.
                    </p>
                    <a href="#" class="text-emerald-600 font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">تحدث الآن <i class="fa-solid fa-arrow-left"></i></a>
                </div>

                <!-- الخدمة الثالثة: خدمة المستشفيات -->
                <div class="bg-white p-8 rounded-2xl shadow-md border border-gray-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group">
                    <div class="w-14 h-14 bg-sky-50 text-brandSky flex items-center justify-center text-2xl rounded-2xl mb-6 group-hover:bg-brandSky group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-hospital-user"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3"> التوجيه للمستشفيات</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">
يعتمد النظام على تحليل احتياجات المستخدم الصحية لتوجيهه نحو المستشفيات والمراكز الصحية الملائمة                    </p>
                    <a href="#" class="text-brandSky font-semibold text-sm inline-flex items-center gap-2 hover:gap-3 transition-all">عرض المستشفيات <i class="fa-solid fa-arrow-left"></i></a>
                </div>

            </div>
        </div>
    </section>

    <!-- الفوتر السفلي (Footer) -->
    <footer class="bg-brandBlue text-white py-8 border-t border-blue-900">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-blue-200">
            &copy; 2026 جميع الحقوق محفوظة لمنصة دوانا الطبية الذكية.
        </div>
    </footer>

    <!-- النافذة المنبثقة التفاعلية الذكية (Login & Register Modal) كما تم التوضيح في لقطة الشاشة 2026-06-06 في 3.29.31 م -->
    <div id="login-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl relative border border-gray-100 mx-4">
            
            <!-- زر الإغلاق العلوي -->
            <button onclick="toggleModal('login-modal')" class="absolute top-4 left-4 text-gray-400 hover:text-gray-600 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

          <div id="login-form" class="space-y-6">
    <div class="text-center space-y-2">
        <img src="{{ asset('images/image copy.png') }}" 
             alt="شعار دوانا" 
             class="w-16 h-16 rounded-full mx-auto object-cover shadow-md border-2 border-brandSky/30 p-0.5">

        <h3 class="text-xl font-bold text-gray-900">تسجيل الدخول للنظام</h3>
    </div>

    @include('auth.login')
    
</div>
        <div id="register-form" class="space-y-6 hidden">
    
    <img src="{{ asset('images/image copy.png') }}" 
         alt="شعار دوانا" 
         class="w-16 h-16 rounded-full mx-auto object-cover shadow-md border-2 border-brandSky/30 p-0.5">

    <div class="text-center space-y-2">
        <h3 class="text-xl font-bold text-gray-900">إنشاء حساب جديد</h3>
    </div>

    @include('auth.register')

</div>

    <!-- جافاسكريبت مدمج للتحكم الاحترافي التفاعلي بالـ Modal والتبديل دون الحاجة لإعادة تحميل الصفحة -->
    <script>
        function toggleModal(modalId, defaultView = 'login') {
            const modal = document.getElementById(modalId);
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                setTimeout(() => { modal.classList.remove('opacity-0'); }, 10);
                switchView(defaultView);
            } else {
                modal.classList.add('opacity-0');
                setTimeout(() => { modal.classList.add('hidden'); }, 300);
            }
        }

   function switchView(view) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            if (view === 'login') {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
            } else {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
            }
        }

        // الكود الجديد المضاف لفتح النافذة المنبثقة تلقائياً عند وجود خطأ في البيانات
       
    </script>
</body>
</html>