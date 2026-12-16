@php
    $currentLang = session('locale', app()->getLocale() ?: 'id');
    $worldLanguages = [
        'id' => '🇮🇩 Indonesia',
        'en' => '🇺🇸 English',
        'ms' => '🇲🇾 Bahasa Melayu',
        'ar' => '🇸🇦 العربية (Arabic)',
        'zh-CN' => '🇨🇳 中文 (简体)',
        'zh-TW' => '🇹🇼 中文 (繁體)',
        'ja' => '🇯🇵 日本語 (Japanese)',
        'ko' => '🇰🇷 한국어 (Korean)',
        'es' => '🇪🇸 Español (Spanish)',
        'fr' => '🇫🇷 Français (French)',
        'de' => '🇩🇪 Deutsch (German)',
        'pt' => '🇵🇹 Português (Portuguese)',
        'ru' => '🇷🇺 Русский (Russian)',
        'hi' => '🇮🇳 हिन्दी (Hindi)',
        'th' => '🇹🇭 ไทย (Thai)',
        'vi' => '🇻🇳 Tiếng Việt',
        'nl' => '🇳🇱 Nederlands (Dutch)',
        'it' => '🇮🇹 Italiano (Italian)',
        'tr' => '🇹🇷 Türkçe (Turkish)',
        'pl' => '🇵🇱 Polski (Polish)',
        'uk' => '🇺🇦 Українська',
        'bn' => '🇧🇩 বাংলা (Bengali)',
        'ur' => '🇵🇰 اردو (Urdu)',
        'fa' => '🇮🇷 فارسی (Persian)',
        'sv' => '🇸🇪 Svenska',
        'no' => '🇳🇴 Norsk',
        'da' => '🇩🇰 Dansk',
        'fi' => '🇫🇮 Suomi',
        'el' => '🇬🇷 Ελληνικά',
        'he' => '🇮🇱 עברית',
        'ro' => '🇷🇴 Română',
        'cs' => '🇨🇿 Čeština',
        'hu' => '🇭🇺 Magyar',
        'tl' => '🇵🇭 Filipino',
        'sw' => '🇰🇪 Kiswahili',
        'ta' => '🇮🇳 தமிழ் (Tamil)',
        'te' => '🇮🇳 తెలుగు (Telugu)',
        'mr' => '🇮🇳 मराठी (Marathi)',
        'gu' => '🇮🇳 ગુજરાતી (Gujarati)',
        'kn' => '🇮🇳 ಕನ್ನಡ (Kannada)',
        'ml' => '🇮🇳 മലയാളം (Malayalam)',
        'pa' => '🇮🇳 ਪੰਜਾਬੀ (Punjabi)',
        'ne' => '🇳🇵 नेपाली (Nepali)',
        'si' => '🇱🇰 සිංහල (Sinhala)',
        'my' => '🇲🇲 မြန်မာ (Burmese)',
        'km' => '🇰🇭 ខ្មែរ (Khmer)',
        'lo' => '🇱🇦 ລາວ (Lao)',
        'uz' => '🇺🇿 Oʻzbekcha',
        'kk' => '🇰🇿 Қазақша',
        'az' => '🇦🇿 Azərbaycan',
        'ka' => '🇬🇪 ქართული',
        'hy' => '🇦🇲 Հայերեն',
        'bg' => '🇧🇬 Български',
        'hr' => '🇭🇷 Hrvatski',
        'sk' => '🇸🇰 Slovenčina',
        'sl' => '🇸🇮 Slovenščina',
        'sr' => '🇷🇸 Српски',
        'et' => '🇪🇪 Eesti',
        'lv' => '🇱🇻 Latviešu',
        'lt' => '🇱🇹 Lietuvių',
        'af' => '🇿🇦 Afrikaans',
    ];
@endphp

<div class="inline-flex items-center gap-1.5 notranslate" translate="no">
    <span class="text-xs" aria-hidden="true">🌐</span>
    <select
        data-world-lang-select
        onchange="window.nstChangeWorldLanguage(this.value)"
        aria-label="Pilih Bahasa Dunia"
        style="background-color: var(--inner, #211833); color: var(--ink, #F6F7FF); border-color: var(--border, #423363);"
        class="px-2.5 py-1 rounded-lg border text-xs font-medium focus:outline-none focus:border-pink-400 cursor-pointer max-w-[165px]"
    >
        @foreach($worldLanguages as $code => $label)
            <option value="{{ $code }}" {{ $currentLang === $code ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>

@once
<style>
    .goog-te-banner-frame.skiptranslate,
    iframe.goog-te-banner-frame,
    .VIpgJd-ZVi9od-ORHb-OEVmcd,
    #goog-gt-tt,
    .goog-te-balloon-frame {
        display: none !important;
        visibility: hidden !important;
    }
    body {
        top: 0px !important;
        position: static !important;
    }
    html.light [data-world-lang-select] {
        background-color: #ece0f4 !important;
        color: #27324A !important;
        border-color: #d8c0e6 !important;
    }
    html.dark [data-world-lang-select],
    html.dark [data-world-lang-select] option {
        background-color: #211833 !important;
        color: #F6F7FF !important;
    }
</style>
<div id="google_translate_element" class="hidden" aria-hidden="true"></div>
<script>
    (function () {
        const STORAGE_KEY = 'nst_world_lang';

        function setGoogTransCookie(lang) {
            const val = (!lang || lang === 'id') ? '' : `/id/${lang}`;
            const host = window.location.hostname;
            if (!val) {
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                document.cookie = `googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=.${host};`;
            } else {
                document.cookie = `googtrans=${val}; path=/;`;
                document.cookie = `googtrans=${val}; path=/; domain=.${host};`;
            }
        }

        function syncSelectBoxes(lang) {
            document.querySelectorAll('[data-world-lang-select]').forEach((el) => {
                if (el.value !== lang) el.value = lang;
            });
        }

        window.googleTranslateElementInit = function () {
            if (!window.google || !window.google.translate) return;
            new window.google.translate.TranslateElement({
                pageLanguage: 'id',
                autoDisplay: false
            }, 'google_translate_element');

            const saved = localStorage.getItem(STORAGE_KEY) || @json($currentLang);
            if (saved && saved !== 'id') {
                setTimeout(() => {
                    const combo = document.querySelector('.goog-te-combo');
                    if (combo && combo.value !== saved) {
                        combo.value = saved;
                        combo.dispatchEvent(new Event('change'));
                    }
                }, 400);
            }
        };

        window.nstChangeWorldLanguage = function (lang) {
            localStorage.setItem(STORAGE_KEY, lang);
            syncSelectBoxes(lang);
            setGoogTransCookie(lang);

            fetch(`/locale/${encodeURIComponent(lang)}`, { credentials: 'same-origin' }).catch(() => {});

            const combo = document.querySelector('.goog-te-combo');
            if (combo && lang !== 'id') {
                combo.value = lang;
                combo.dispatchEvent(new Event('change'));
            } else {
                window.location.reload();
            }
        };

        // Initialize cookie & select box before Google script loads
        const activeLang = localStorage.getItem(STORAGE_KEY) || @json($currentLang);
        if (activeLang && activeLang !== 'id') {
            setGoogTransCookie(activeLang);
        }
        document.addEventListener('DOMContentLoaded', () => syncSelectBoxes(activeLang));

        if (!document.getElementById('nst-google-translate-js')) {
            const s = document.createElement('script');
            s.id = 'nst-google-translate-js';
            s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            s.async = true;
            document.head.appendChild(s);
        }
    })();
</script>
@endonce
