@php
    $navItems = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About Us', 'route' => 'about'],
        ['label' => 'Services', 'route' => 'services'],
        ['label' => 'Our Commitment', 'route' => 'commitment'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp

<nav id="navbar" style="position:fixed;top:0;left:0;right:0;z-index:50;background:rgba(255,255,255,0.96);backdrop-filter:blur(14px);border-bottom:1px solid rgba(10,22,40,0.06);transition:box-shadow 0.3s;">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:flex;align-items:center;justify-content:space-between;height:4.75rem;">
            <x-logo />

            <div class="hidden lg:flex" style="align-items:center;gap:0.15rem;">
                @foreach($navItems as $item)
                    @php($isActive = request()->routeIs($item['route']))
                    <a href="{{ route($item['route']) }}" class="site-nav-link {{ $isActive ? 'is-active' : '' }}" @if($isActive) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="hidden lg:flex" style="align-items:center;gap:0.75rem;">
                <a href="{{ route('contact') }}" class="btn-gold" style="padding:0.7rem 1.25rem;font-size:0.84rem;border-radius:0.7rem;">
                    Start Your Journey
                    <svg style="width:1rem;height:1rem;margin-left:0.45rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <button id="menu-toggle" class="menu-toggle" style="width:2.75rem;height:2.75rem;align-items:center;justify-content:center;border-radius:0.75rem;border:1px solid rgba(10,22,40,0.08);background:white;cursor:pointer;" aria-label="Toggle menu" aria-controls="mobile-menu" aria-expanded="false">
                <svg id="icon-open" style="width:1.4rem;height:1.4rem;color:#0A1628;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="icon-close" style="width:1.4rem;height:1.4rem;color:#0A1628;display:none;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
</nav>

<div id="mobile-overlay" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(7,27,51,0.55);z-index:99;opacity:0;pointer-events:none;transition:opacity 0.3s;"></div>

<div id="mobile-menu" inert aria-hidden="true" style="position:fixed;top:0;right:0;width:360px;max-width:88vw;height:100vh;height:100dvh;padding-bottom:env(safe-area-inset-bottom);background:white;z-index:100;transform:translateX(100%);transition:transform 0.3s ease;overflow-y:auto;box-shadow:-20px 0 50px rgba(7,27,51,0.15);">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9;">
        <x-logo />
        <button id="menu-close" style="width:2.75rem;height:2.75rem;display:flex;align-items:center;justify-content:center;border-radius:0.625rem;border:none;background:#f8fafc;cursor:pointer;" aria-label="Close menu">
            <svg style="width:1.4rem;height:1.4rem;color:#0A1628;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <div style="padding:0.75rem;">
        @foreach($navItems as $item)
            @php($isActive = request()->routeIs($item['route']))
            <a href="{{ route($item['route']) }}" class="site-nav-link site-nav-link--mobile {{ $isActive ? 'is-active' : '' }}" @if($isActive) aria-current="page" @endif>
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>

    <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;">
        <a href="{{ route('contact') }}" style="display:block;text-align:center;text-decoration:none;width:100%;padding:0.9rem;border-radius:0.75rem;font-weight:700;font-size:0.9rem;color:#0A1628;background:linear-gradient(135deg,#E1C072,#C9A84C,#A88A3E);box-shadow:0 8px 20px rgba(201,168,76,0.3);">
            Start Your Journey
        </a>
    </div>
</div>

<script>
(function() {
    var toggle = document.getElementById('menu-toggle');
    var close = document.getElementById('menu-close');
    var menu = document.getElementById('mobile-menu');
    var overlay = document.getElementById('mobile-overlay');
    var iconOpen = document.getElementById('icon-open');
    var iconClose = document.getElementById('icon-close');
    var navbar = document.getElementById('navbar');

    function openMenu() {
        menu.inert = false;
        menu.setAttribute('aria-hidden', 'false');
        menu.style.transform = 'translateX(0)';
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'auto';
        toggle.setAttribute('aria-expanded', 'true');
        iconOpen.style.display = 'none';
        iconClose.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    function closeMenu() {
        menu.style.transform = 'translateX(100%)';
        menu.inert = true;
        menu.setAttribute('aria-hidden', 'true');
        overlay.style.opacity = '0';
        overlay.style.pointerEvents = 'none';
        toggle.setAttribute('aria-expanded', 'false');
        iconOpen.style.display = 'block';
        iconClose.style.display = 'none';
        document.body.style.overflow = '';
        toggle.focus();
    }

    toggle.addEventListener('click', openMenu);
    close.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);
    menu.querySelectorAll('a').forEach(function(link) { link.addEventListener('click', closeMenu); });
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeMenu(); });

    if (navbar) {
        function onScroll() {
            navbar.style.boxShadow = window.scrollY > 20 ? '0 10px 30px rgba(7,27,51,0.07)' : 'none';
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('load', onScroll);
        onScroll();
    }
})();
</script>
