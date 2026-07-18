function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebar.classList.contains('sidebar-closed')) {
        sidebar.classList.remove('sidebar-closed');
        sidebar.classList.add('sidebar-open');
        overlay.classList.remove('hidden');
    } else {
        sidebar.classList.add('sidebar-closed');
        sidebar.classList.remove('sidebar-open');
        overlay.classList.add('hidden');
    }
}



function toggleDropdown(event) {
    // منع انتشار الحدث عشان القائمة ما تقفلش فوراً
    event.stopPropagation();
    const menu = document.getElementById('dropdownMenu');
    const chevron = document.getElementById('userChevron');

    // تبديل الكلاسات اللي بتتحكم في الظهور
    if (menu.classList.contains('invisible')) {
        closeThemeDropdown();
        closeLanguageDropdown();
        menu.classList.remove('invisible', 'opacity-0');
        menu.classList.add('visible', 'opacity-100');
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    } else {
        closeUserDropdown();
    }
}

function closeUserDropdown() {
    const menu = document.getElementById('dropdownMenu');
    const chevron = document.getElementById('userChevron');
    if (!menu) return;
    menu.classList.add('invisible', 'opacity-0');
    menu.classList.remove('visible', 'opacity-100');
    if (chevron) chevron.style.transform = 'rotate(0deg)';
}


//Theme
// ===== THEME SYSTEM =====

const THEMES = {
    gold: { swatch: 'linear-gradient(135deg,#d4af37,#f9e29c,#b8860b)' },
    blue: { swatch: 'linear-gradient(135deg,#3b82f6,#93c5fd,#1d4ed8)' },
    emerald: { swatch: 'linear-gradient(135deg,#10b981,#6ee7b7,#047857)' },
    purple: { swatch: 'linear-gradient(135deg,#8b5cf6,#c4b5fd,#5b21b6)' },
    rose: { swatch: 'linear-gradient(135deg,#f43f5e,#fda4af,#be123c)' },
    // light: { swatch: 'linear-gradient(135deg,#d4af37,#f9e29c,#b8860b)' },
    light: { swatch: 'linear-gradient(135deg,#1e293b,#475569,#0f172a)' },

};

function applyTheme(theme) {
    // تطبيق على الـ html
    document.documentElement.setAttribute('data-theme', theme);

    // حفظ في localStorage
    localStorage.setItem('yaqoot-theme', theme);

    // تحديث السواتش في الزرار
    const swatch = document.getElementById('currentThemeSwatch');
    if (swatch) swatch.style.background = THEMES[theme]?.swatch || '';

    // تحديث حالة الأزرار (active / check icon)
    document.querySelectorAll('[data-theme-btn]').forEach(btn => {
        const isActive = btn.dataset.themeBtn === theme;
        btn.classList.toggle('active', isActive);
        const check = btn.querySelector('.theme-check');
        if (check) check.style.opacity = isActive ? '1' : '0';
    });

    // أغلق القائمة
    closeThemeDropdown();
}

function toggleThemeDropdown(event) {
    event.stopPropagation();
    const menu = document.getElementById('themeDropdownMenu');
    const chevron = document.getElementById('themeChevron');
    const isHidden = menu.classList.contains('invisible');

    if (isHidden) {
        menu.classList.remove('invisible', 'opacity-0', 'scale-95');
        menu.classList.add('visible', 'opacity-100', 'scale-100');
        chevron.style.transform = 'rotate(180deg)';
    } else {
        closeThemeDropdown();
    }
}

function closeThemeDropdown() {
    const menu = document.getElementById('themeDropdownMenu');
    const chevron = document.getElementById('themeChevron');
    if (!menu) return;
    menu.classList.add('invisible', 'opacity-0', 'scale-95');
    menu.classList.remove('visible', 'opacity-100', 'scale-100');
    if (chevron) chevron.style.transform = 'rotate(0deg)';
}

function toggleLanguageDropdown(event) {
    event.stopPropagation();
    const menu = document.getElementById('languageDropdownMenu');
    const chevron = document.getElementById('languageChevron');
    const isHidden = menu.classList.contains('invisible');

    if (isHidden) {
        menu.classList.remove('invisible', 'opacity-0', 'scale-95');
        menu.classList.add('visible', 'opacity-100', 'scale-100');
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    } else {
        closeLanguageDropdown();
    }
}

function closeLanguageDropdown() {
    const menu = document.getElementById('languageDropdownMenu');
    const chevron = document.getElementById('languageChevron');
    if (!menu) return;
    menu.classList.add('invisible', 'opacity-0', 'scale-95');
    menu.classList.remove('visible', 'opacity-100', 'scale-100');
    if (chevron) chevron.style.transform = 'rotate(0deg)';
}

// إغلاق لو ضغط برة
window.addEventListener('click', function (e) {
    if (!e.target.closest('#themeSwitcher')) closeThemeDropdown();
    if (!e.target.closest('#languageSwitcher')) closeLanguageDropdown();
    if (!e.target.closest('#userMenu')) closeUserDropdown();
});

// ===== تطبيق الثيم المحفوظ عند فتح الصفحة =====
(function initTheme() {
    const saved = localStorage.getItem('yaqoot-theme') || 'gold';
    applyTheme(saved);
})();



// Handel theme
// دالة التبديل السريع بين الفاتح والداكن
function handleThemeToggle() {
    const htmlEl = document.documentElement;
    // إذا لم يكن هناك ثيم محدد، نعتبر الافتراضي غامق (dark) بناءً على ملف الـ CSS بتاعنا
    const currentTheme = htmlEl.getAttribute('data-theme') || 'dark';
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

    // استدعاء دالة التطبيق الحالية عندك في السيستم
    if (typeof applyTheme === 'function') {
        applyTheme(newTheme);
    } else {
        htmlEl.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    }

    syncThemeIcons(newTheme);
}

// دالة لمزامنة الأيقونات عند تحميل الصفحة أو تبديلها
function syncThemeIcons(theme) {
    const moonIcon = document.getElementById('theme-icon-moon');
    const sunIcon = document.getElementById('theme-icon-sun');

    if (!moonIcon || !sunIcon) return;

    if (theme === 'light') {
        // إذا كنا في الفاتح، نظهر القمر عشان نلمح للمستخدم إنه يقدر يقلب ليل / غامق
        moonIcon.classList.remove('hidden');
        sunIcon.classList.add('hidden');
    } else {
        // إذا كنا في الغامق، نظهر الشمس عشان يقلب نهار / فاتح
        sunIcon.classList.remove('hidden');
        moonIcon.classList.add('hidden');
    }
}

// عند تشغيل الصفحة تأكد من مزامنة الأيقونة الحالية المترابطة مع الـ LocalStorage أو الـ Session
document.addEventListener('DOMContentLoaded', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme') || localStorage.getItem('theme') || 'dark';
    syncThemeIcons(currentTheme);
});



//QR Scanner

let html5QrcodeScanner = null;

function toggleScanner() {
    const container = document.getElementById('scannerContainer');

    // لو الكاميرا مفتوحة.. اقفلها
    if (!container.classList.contains('hidden')) {
        stopScanner();
        return;
    }

    // إظهار حاوية الكاميرا
    container.classList.remove('hidden');

    // إعدادات السكنر
    html5QrcodeScanner = new Html5Qrcode("reader");

    const config = {
        fps: 20, // زودنا الفريمات لـ 20 علشان اللقط يكون أسرع بكتير
        qrbox: function (viewfinderWidth, viewfinderHeight) {
            // جعل مربع التركيز مستطيل ومناسب أكتر لشكل الباركود الطولي وتيكيت الذهب
            return {
                width: viewfinderWidth * 0.8,
                height: viewfinderHeight * 0.4
            };
        },
        // تحديد الصيغ المدعومة (الـ QR + أشهر أنواع الباركود الطولي المستخدمة في الموازين والطباعة)
        formatsToSupport: [
            Html5QrcodeSupportedFormats.QR_CODE,
            Html5QrcodeSupportedFormats.CODE_128, // الأكثر استخداماً في طباعة تيكيت المحلات
            Html5QrcodeSupportedFormats.EAN_13,   // باركود المنتجات العالمي
            Html5QrcodeSupportedFormats.CODE_39
        ]
    };

    // تشغيل الكاميرا الخلفية (أو الـ Webcam الافتراضية للابتوب)
    html5QrcodeScanner.start(
        { facingMode: "environment" }, // "environment" للكاميرا الخلفية للموبايل، وتشتغل عادي ويب كام للابتوب
        config,
        onScanSuccess,
        onScanFailure
    ).catch((err) => {
        console.error("فشل في تشغيل الكاميرا:", err);
        alert("تأكد من إعطاء صلاحية الكاميرا للمتصفح");
    });
}

// الدالة اللي بتتنفذ لما الـ QR يتقرأ بنجاح
function onScanSuccess(decodedText, decodedResult) {
    // 1. حط الكود المقروء في خانة البحث
    const searchInput = document.getElementById('productSearchInput');
    searchInput.value = decodedText;

    // 2. اقفل الكاميرا علطول علشان توفر طاقة وماتفضلش شغالة
    stopScanner();

    // 3. هنا تقدر تنادي على الفانكشن بتاعتك اللي بتعمل سيرش في الداتابيز
    // مثلاً: fetchProductByCode(decodedText);
    Livewire.dispatch('barcodeScanner', { barcode: decodedText });
}

// دالة الفشل (بتشتغل في كل فريم مشافش فيه كود، سيبها فاضية علشان البروزر ميهنجش)
function onScanFailure(error) {
    // كود الفشل صامت تماماً لتجنب الإزعاج أثناء تحريك الكاميرا
}

// دالة إيقاف الكاميرا وإخفائها
function stopScanner() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.stop().then(() => {
            document.getElementById('scannerContainer').add('hidden');
        }).catch((err) => {
            console.error("خطأ أثناء إيقاف الكاميرا:", err);
            // للاحتياط لو حصل تعليق نخفي الحاوية
            document.getElementById('scannerContainer').classList.add('hidden');
        });
    } else {
        document.getElementById('scannerContainer').classList.add('hidden');
    }
}