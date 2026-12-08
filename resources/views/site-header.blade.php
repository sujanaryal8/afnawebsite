@php
    $isHomepage = $pageType === 'home';
    $homepage = route('home');
    $navItems = [
        ['key' => 'nav0', 'label' => 'Menu: Home', 'text' => $texts['nav0'] ?? 'Home', 'href' => $isHomepage ? '#hero' : $homepage.'#hero', 'active' => 'home'],
        ['key' => 'nav1', 'label' => 'Menu: About Us', 'text' => $texts['nav1'] ?? 'About Us', 'href' => $isHomepage ? '#about' : $homepage.'#about', 'active' => ''],
        ['key' => 'nav2', 'label' => 'Menu: Profile of Members', 'text' => $texts['nav2'] ?? 'Profile of Members', 'href' => $isHomepage ? '#members' : route('profiles.index'), 'active' => 'profiles'],
        ['key' => 'nav3', 'label' => 'Menu: News & Events', 'text' => $texts['nav3'] ?? 'News & Events', 'href' => $isHomepage ? '#news-events' : route('news.index'), 'active' => 'news'],
        ['key' => 'nav4', 'label' => 'Menu: Gallery', 'text' => $texts['nav4'] ?? 'Gallery', 'href' => $isHomepage ? '#gallery' : route('gallery.index'), 'active' => 'gallery'],
        ['key' => 'nav5', 'label' => 'Menu: Contact Us', 'text' => $texts['nav5'] ?? 'Contact Us', 'href' => $isHomepage ? '#contact' : $homepage.'#contact', 'active' => ''],
    ];
@endphp
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-sm border-b border-blue-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20 sm:h-24">
            <a href="{{ $isHomepage ? '#hero' : $homepage.'#hero' }}" class="flex items-center space-x-3 sm:space-x-4 group">
                <div id="brandLogoContainer" class="w-14 h-14 sm:w-16 sm:h-16 flex-shrink-0 transition-transform duration-300 group-hover:scale-105">
                    @if(!empty($branding['logo']))
                        <img src="{{ $branding['logo'] }}" alt="Logo" class="w-full h-full object-contain">
                    @else
                        <svg viewBox="0 0 200 200" class="w-full h-full drop-shadow-sm" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="100" cy="100" r="95" fill="#ffffff" stroke="#1E3A8A" stroke-width="3"/>
                            <circle cx="100" cy="100" r="64" fill="none" stroke="#1E3A8A" stroke-width="2.5"/>
                            <defs><path id="topTextArc" d="M 24,100 A 76,76 0 1,1 176,100"/></defs>
                            <text fill="#1E3A8A" font-size="15.2" font-weight="700" font-family="Plus Jakarta Sans, Arial, sans-serif" letter-spacing="0.4">
                                <textPath href="#topTextArc" startOffset="50%" text-anchor="middle">Association of Former Nepali Ambassadors</textPath>
                            </text>
                            <polygon points="88,43 116,58 96,58 116,74 88,74" fill="#DC143C" stroke="#1E3A8A" stroke-width="2" stroke-linejoin="round"/>
                            <circle cx="94" cy="54" r="3.2" fill="#ffffff"/><circle cx="95" cy="67" r="4.2" fill="#ffffff"/>
                            <line x1="38" y1="81" x2="162" y2="81" stroke="#1E3A8A" stroke-width="3"/>
                            <text x="100" y="112" text-anchor="middle" fill="#DC143C" font-size="33" font-weight="900" font-family="Arial Black, sans-serif" letter-spacing="1.5">AFNA</text>
                            <line x1="38" y1="120" x2="162" y2="120" stroke="#1E3A8A" stroke-width="3"/>
                            <text id="sealYear" data-cms="sealYear" data-label="Logo seal year (default logo only)" data-group="1. Header & Menu" x="100" y="147" text-anchor="middle" fill="#1E3A8A" font-size="22" font-weight="800" font-family="Plus Jakarta Sans, Arial, sans-serif">{{ $texts['sealYear'] ?? '2078' }}</text>
                            <polygon points="100,170 103,178 112,178 105,183 107,191 100,186 93,191 95,183 88,178 97,178" fill="#1E3A8A"/>
                        </svg>
                    @endif
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center space-x-2">
                        <span id="brandAcronym" data-cms="brandAcronym" data-label="Short name" data-group="1. Header & Menu" class="text-xl sm:text-2xl font-extrabold text-afna-primary tracking-tight leading-none">{{ $texts['brandAcronym'] ?? 'AFNA' }}</span>
                        <span id="brandYearBadge" data-cms="brandYearBadge" data-label="Year badge" data-group="1. Header & Menu" class="hidden sm:inline-block text-[10px] font-bold bg-afna-light text-afna-primary px-2 py-0.5 rounded border border-blue-200">{{ $texts['brandYearBadge'] ?? 'Est. 2078' }}</span>
                    </div>
                    <span id="brandFullName" data-cms="brandFullName" data-label="Full name" data-group="1. Header & Menu" class="text-xs sm:text-sm font-bold text-slate-800 tracking-tight mt-1 leading-snug">{{ $texts['brandFullName'] ?? 'Association of Former Nepali Ambassadors' }}</span>
                    <span class="text-[10px] sm:text-xs font-medium text-slate-500 hidden sm:block" data-cms="brandTagline" data-label="Tagline under name" data-group="1. Header & Menu">{{ $texts['brandTagline'] ?? 'Diplomatic Excellence for National Interest' }}</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center space-x-7">
                @foreach($navItems as $item)
                    <a href="{{ $item['href'] }}" class="nav-link py-2 text-sm font-semibold text-slate-700 hover:text-afna-primary transition {{ $pageType === $item['active'] ? 'active' : '' }}" data-cms="{{ $item['key'] }}" data-label="{{ $item['label'] }}" data-group="1. Header & Menu">{{ $item['text'] }}</a>
                @endforeach
            </nav>

            <button id="mobileMenuBtn" class="lg:hidden text-afna-primary focus:outline-none p-2" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobileMenu">
                <i class="fa-solid fa-bars text-2xl"></i>
            </button>
        </div>
    </div>

    <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-blue-100 px-4 pt-2 pb-4 space-y-2">
        @foreach($navItems as $item)
            <a href="{{ $item['href'] }}" class="mobile-nav-link block py-2 text-base font-semibold text-slate-800 hover:text-afna-primary">{{ $item['text'] }}</a>
        @endforeach
    </div>
</header>
<script>
    (() => {
        const button = document.getElementById('mobileMenuBtn');
        const menu = document.getElementById('mobileMenu');
        if (!button || !menu) return;
        button.addEventListener('click', () => {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', String(!isExpanded));
            menu.classList.toggle('hidden', isExpanded);
        });
        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
                button.setAttribute('aria-expanded', 'false');
            });
        });
    })();
</script>
