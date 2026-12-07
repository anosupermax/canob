@php
    $footerSettings = \Illuminate\Support\Facades\Schema::hasTable('site_settings')
        ? \App\Models\SiteSetting::query()
            ->whereIn('key', [
                'site_whatsapp',
                'social_facebook',
                'social_instagram',
                'social_linkedin',
                'social_tiktok',
                'social_youtube',
            ])
            ->pluck('value', 'key')
        : collect();

    $socialLinks = collect([
        ['key' => 'social_facebook', 'label' => 'Facebook', 'icon' => 'facebook'],
        ['key' => 'social_instagram', 'label' => 'Instagram', 'icon' => 'instagram'],
        ['key' => 'social_linkedin', 'label' => 'LinkedIn', 'icon' => 'linkedin'],
        ['key' => 'social_tiktok', 'label' => 'TikTok', 'icon' => 'tiktok'],
        ['key' => 'social_youtube', 'label' => 'YouTube', 'icon' => 'youtube'],
    ])->map(fn ($social) => [...$social, 'url' => $footerSettings->get($social['key'])]);

    $whatsappNumber = preg_replace('/\D+/', '', (string) $footerSettings->get('site_whatsapp', ''));
    if (strlen($whatsappNumber) === 11 && str_starts_with($whatsappNumber, '0')) {
        $whatsappNumber = '234' . substr($whatsappNumber, 1);
    }
    $whatsappUrl = strlen($whatsappNumber) >= 8 && strlen($whatsappNumber) <= 15
        ? 'https://wa.me/' . $whatsappNumber
        : null;
@endphp

<footer style="background:#071B33;color:white;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-12rem;right:-8rem;width:28rem;height:28rem;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,0.14),transparent 65%);"></div>
    <div style="position:absolute;bottom:-14rem;left:-10rem;width:32rem;height:32rem;border-radius:50%;background:radial-gradient(circle,rgba(11,61,145,0.28),transparent 65%);"></div>

    <div style="max-width:80rem;margin:0 auto;padding:4.5rem 1rem 2rem;position:relative;z-index:1;">
        <div style="display:grid;gap:2.5rem;" class="md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-logo variant="light" />
                <p style="color:#94a3b8;font-size:0.9rem;line-height:1.8;margin:1.5rem 0;max-width:24rem;">
                    A Nigerian travel and tourism company committed to reliable, professional, and customer-focused travel solutions for individuals, families, businesses, and corporate organisations.
                </p>
                <div style="display:inline-flex;align-items:center;gap:0.55rem;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:9999px;padding:0.45rem 0.9rem;color:#cbd5e1;font-size:0.75rem;font-weight:600;">
                    <span style="width:0.45rem;height:0.45rem;border-radius:50%;background:#25D366;box-shadow:0 0 0 4px rgba(37,211,102,0.12);"></span>
                    Duly registered and incorporated in Nigeria
                </div>
            </div>

            <div class="lg:col-span-2">
                <h3 style="font-weight:700;margin-bottom:1.15rem;font-size:0.8rem;letter-spacing:0.12em;text-transform:uppercase;color:#E1C072;">Company</h3>
                <ul style="list-style:none;padding:0;display:flex;flex-direction:column;gap:0.8rem;">
                    <li><a href="{{ route('home') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Home</a></li>
                    <li><a href="{{ route('about') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">About Us</a></li>
                    <li><a href="{{ route('services') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Services</a></li>
                    <li><a href="{{ route('commitment') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Our Commitment</a></li>
                    <li><a href="{{ route('contact') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Contact</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 style="font-weight:700;margin-bottom:1.15rem;font-size:0.8rem;letter-spacing:0.12em;text-transform:uppercase;color:#E1C072;">Core Services</h3>
                <ul style="list-style:none;padding:0;display:flex;flex-direction:column;gap:0.8rem;">
                    <li><a href="{{ route('services') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Flight Bookings</a></li>
                    <li><a href="{{ route('services') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Visa Advisory</a></li>
                    <li><a href="{{ route('services') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Hotel Reservations</a></li>
                    <li><a href="{{ route('services') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Airport Transfers</a></li>
                    <li><a href="{{ route('services') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Tour Packages</a></li>
                    <li><a href="{{ route('services') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Travel Insurance</a></li>
                    <li><a href="{{ route('services') }}" class="footer-link" style="color:#94a3b8;font-size:0.875rem;text-decoration:none;transition:color 0.2s;">Study Abroad Visa</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 style="font-weight:700;margin-bottom:1.15rem;font-size:0.8rem;letter-spacing:0.12em;text-transform:uppercase;color:#E1C072;">Plan Your Journey</h3>
                <p style="color:#94a3b8;font-size:0.875rem;line-height:1.8;margin-bottom:1.25rem;">
                    Tell us where you want to go. We will help with the visa, flights, accommodation, and every detail in between.
                </p>
                <a href="{{ route('contact') }}" style="display:inline-flex;align-items:center;justify-content:center;padding:0.75rem 1.1rem;border-radius:0.7rem;font-weight:700;font-size:0.82rem;color:#0A1628;background:linear-gradient(135deg,#E1C072,#C9A84C,#A88A3E);text-decoration:none;box-shadow:0 8px 20px rgba(201,168,76,0.2);">
                    Send an Enquiry
                    <svg style="width:1rem;height:1rem;margin-left:0.45rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>

    <div style="border-top:1px solid rgba(255,255,255,0.08);position:relative;z-index:1;">
        <div style="max-width:80rem;margin:0 auto;padding:1.5rem 1rem;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;">
            <p style="color:#64748b;font-size:0.78rem;">
                &copy; {{ date('Y') }} Canobs Global Travel and Tours Limited. All rights reserved.
            </p>
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:1rem 1.5rem;">
                <a href="{{ route('privacy') }}" class="footer-link" style="color:#64748b;font-size:0.78rem;text-decoration:none;transition:color 0.2s;">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="footer-link" style="color:#64748b;font-size:0.78rem;text-decoration:none;transition:color 0.2s;">Terms &amp; Conditions</a>
                <a href="#top" class="footer-link" style="color:#64748b;font-size:0.78rem;text-decoration:none;transition:color 0.2s;">Back to top ↑</a>
            </div>
        </div>
    </div>
</footer>

<section class="footer-social-strip" aria-label="Social media links">
    <div class="footer-social-inner">
        <p>Follow Canobs</p>
        <nav aria-label="Social media">
            @foreach($socialLinks as $social)
                @if(filled($social['url']))
                    <a class="social-icon-link" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Canobs on {{ $social['label'] }}" title="{{ $social['label'] }}">
                        <x-social-icon :name="$social['icon']" />
                    </a>
                @else
                    <span class="social-icon-link is-unconfigured" aria-disabled="true" aria-label="{{ $social['label'] }} profile link not configured" title="{{ $social['label'] }} profile link not configured">
                        <x-social-icon :name="$social['icon']" />
                    </span>
                @endif
            @endforeach
        </nav>
    </div>
</section>

<a class="whatsapp-btn whatsapp-pulse {{ $whatsappUrl ? '' : 'whatsapp-btn--fallback' }}"
   href="{{ $whatsappUrl ?: route('contact') }}"
   @if($whatsappUrl) target="_blank" rel="noopener noreferrer" @endif
   aria-label="{{ $whatsappUrl ? 'Chat with Canobs on WhatsApp' : 'WhatsApp is not configured. Open the contact form.' }}"
   title="{{ $whatsappUrl ? 'Chat with us on WhatsApp' : 'Send a travel enquiry' }}">
    <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.2 11.6a8.2 8.2 0 0 1-12.1 7.2L3 20l1.2-4.8a8.2 8.2 0 1 1 16-3.6Z"/><path d="M8.8 8.2c.2-.5.4-.5.7-.5h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4-.1.6l-.5.7c-.2.2-.2.4 0 .6.4.7 1 1.3 1.7 1.7.2.1.4.1.6-.1l.7-.8c.2-.2.4-.2.7-.1l1.6.8c.3.1.4.3.4.5 0 .3-.2 1.2-.8 1.6-.5.4-1.2.6-2 .4-1-.2-2.3-.8-3.5-1.9-1.2-1.1-2-2.5-2.2-3.5-.2-.9.1-1.7.5-2.1Z"/></svg>
    <span class="whatsapp-tooltip">{{ $whatsappUrl ? 'Chat on WhatsApp' : 'Send a travel enquiry' }}</span>
</a>

<style>
    .footer-link:hover { color: #E1C072 !important; }
</style>
