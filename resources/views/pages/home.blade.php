@extends('layouts.app')

@section('title', 'Canobs Global Travel and Tours Limited | Travel, Visa & Tour Services')
@section('meta_description', 'Canobs Global Travel and Tours Limited provides reliable visa advisory, flight reservations, hotel bookings, airport transfers, tour packages, travel insurance, and study abroad visa processing in Nigeria and abroad.')
@section('meta_keywords', 'travel agency Nigeria, visa advisory, flight booking, hotel reservation, airport transfers, tour packages, travel insurance, study abroad visa, Canobs Global Travel')

@section('content')
<section id="top" class="home-hero" data-hero-carousel role="region" aria-roledescription="carousel" aria-label="Canobs travel highlights">
    <div class="home-hero__images" aria-hidden="true">
        <div class="home-hero__image-slide is-active" data-hero-image>
            <img src="{{ asset('images/canobs/hero-plane.jpg') }}" alt="" fetchpriority="high">
        </div>
        <div class="home-hero__image-slide" data-hero-image>
            <img src="{{ asset('images/canobs/tour-bali.jpg') }}" alt="" loading="lazy">
        </div>
        <div class="home-hero__image-slide" data-hero-image>
            <img src="{{ asset('images/canobs/beach.jpg') }}" alt="" loading="lazy">
        </div>
    </div>
    <div class="home-hero__overlay" aria-hidden="true"></div>
    <div class="home-hero__inner">
        <div class="home-hero__layout">
            <div class="home-hero__main">
                <div class="home-hero__copy-track" aria-live="off">
                    <article class="home-hero__copy is-active" data-hero-slide role="group" aria-roledescription="slide" aria-label="1 of 3">
                        <div class="home-hero__eyebrow"><span></span>Duly registered and incorporated in Nigeria</div>
                        <h1 class="home-hero__title">Travel the world with <span>confidence.</span></h1>
                        <p class="home-hero__description">Reliable, professional travel support for individuals, families, businesses, and corporate organisations.</p>
                        <div class="home-hero__actions">
                            <a href="{{ route('services') }}" class="btn-gold">Explore our services <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                            <a href="{{ route('contact') }}" class="home-hero__secondary-action">Plan your journey</a>
                        </div>
                    </article>
                    <article class="home-hero__copy" data-hero-slide role="group" aria-roledescription="slide" aria-label="2 of 3" aria-hidden="true" inert>
                        <div class="home-hero__eyebrow"><span></span>Make time for somewhere new</div>
                        <h2 class="home-hero__title">Find room for <span>discovery.</span></h2>
                        <p class="home-hero__description">Bring flights, stays, and tour planning together for a trip that feels easier to look forward to.</p>
                        <div class="home-hero__actions">
                            <a href="{{ route('services') }}" class="btn-gold">Explore holidays <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                            <a href="{{ route('contact') }}" class="home-hero__secondary-action">Start an enquiry</a>
                        </div>
                    </article>
                    <article class="home-hero__copy" data-hero-slide role="group" aria-roledescription="slide" aria-label="3 of 3" aria-hidden="true" inert>
                        <div class="home-hero__eyebrow"><span></span>Travel for study, work, and opportunity</div>
                        <h2 class="home-hero__title">Go further with <span>purpose.</span></h2>
                        <p class="home-hero__description">Coordinate study abroad plans, business trips, and travel details with support shaped around your schedule.</p>
                        <div class="home-hero__actions">
                            <a href="{{ route('services') }}" class="btn-gold">Explore travel support <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                            <a href="{{ route('contact') }}" class="home-hero__secondary-action">Talk to our team</a>
                        </div>
                    </article>
                </div>

                <div class="home-hero__controls" role="group" aria-label="Carousel controls">
                    <button class="home-hero__arrow" type="button" data-hero-previous aria-label="Previous slide" title="Previous slide">
                        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6"/></svg>
                    </button>
                    <div class="home-hero__indicators" role="group" aria-label="Choose a slide">
                        <button class="is-active" type="button" data-hero-indicator="0" aria-label="Show slide 1" aria-current="true"></button>
                        <button type="button" data-hero-indicator="1" aria-label="Show slide 2"></button>
                        <button type="button" data-hero-indicator="2" aria-label="Show slide 3"></button>
                    </div>
                    <button class="home-hero__arrow" type="button" data-hero-next aria-label="Next slide" title="Next slide">
                        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </button>
                    <span class="home-hero__counter" data-hero-counter aria-live="off"><span data-hero-current>01</span> <span>/ 03</span></span>
                </div>
            </div>

            <aside class="home-hero__highlights" aria-label="Travel services">
                <p class="home-hero__highlights-label">Travel support, all in one place</p>
                @foreach([
                    'Visa advisory services',
                    'Flight reservations and bookings',
                    'Hotel reservations',
                    'Airport transfers',
                    'Tour packages',
                    'Travel insurance',
                    'Study abroad visa processing',
                ] as $item)
                    <div class="home-hero__highlight">
                        <span><svg viewBox="0 0 20 20" aria-hidden="true" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg></span>
                        {{ $item }}
                    </div>
                @endforeach
            </aside>
        </div>
    </div>
</section>

<section style="position:relative;margin-top:-3.5rem;z-index:30;padding-bottom:1rem;">
    <div style="max-width:72rem;margin:0 auto;padding:0 1rem;">
        <div style="background:white;border-radius:1.25rem;padding:1.5rem;box-shadow:0 20px 60px rgba(7,27,51,0.12);border:1px solid rgba(7,27,51,0.06);">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach([
                    ['title' => 'Registered in Nigeria', 'text' => 'Duly incorporated travel company', 'icon' => 'immigration'],
                    ['title' => '7 Core Services', 'text' => 'End-to-end travel solutions', 'icon' => 'tour'],
                    ['title' => 'Individuals & Corporates', 'text' => 'Tailored to every client', 'icon' => 'corporate'],
                    ['title' => 'Global Connections', 'text' => 'Across borders and industries', 'icon' => 'trade'],
                ] as $item)
                    <div style="display:flex;align-items:flex-start;gap:0.7rem;">
                        <div style="width:2.4rem;height:2.4rem;border-radius:0.7rem;background:rgba(11,61,145,0.07);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#0B3D91;">
                            <x-service-icon name="{{ $item['icon'] }}" style="width:1.15rem;height:1.15rem;" />
                        </div>
                        <div>
                            <div style="font-size:0.84rem;font-weight:700;color:#0A1628;line-height:1.3;">{{ $item['title'] }}</div>
                            <div style="font-size:0.72rem;color:#64748b;margin-top:0.22rem;line-height:1.45;">{{ $item['text'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:grid;gap:2rem;align-items:end;margin-bottom:2rem;" class="lg:grid-cols-2">
            <div class="reveal">
                <div style="display:inline-flex;align-items:center;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">Our services</div>
                <h2 class="section-title" style="margin-bottom:0;">Seven services. One coordinated journey.</h2>
            </div>
            <p class="reveal" style="color:#64748b;line-height:1.8;margin:0;max-width:34rem;">From visa advice and flight bookings to hotels, transfers, tours, insurance, and study abroad support, we cover the details that make travel easier.</p>
        </div>

        @php
            $homeServices = [
                ['id' => 'visa-advisory', 'title' => 'Visa Advisory Services', 'text' => 'Understand requirements, prepare documents, and approach your application with clarity.', 'icon' => 'visa'],
                ['id' => 'flight-reservations', 'title' => 'Flight Reservations', 'text' => 'Compare routes, fares, and schedules for domestic and international travel.', 'icon' => 'flight'],
                ['id' => 'hotel-reservations', 'title' => 'Hotel Reservations', 'text' => 'Find accommodation that fits your location, budget, and travel style.', 'icon' => 'hotel'],
                ['id' => 'airport-transfers', 'title' => 'Airport Transfers', 'text' => 'Arrange reliable pickups and drop-offs around your flight schedule.', 'icon' => 'transfer'],
                ['id' => 'tour-packages', 'title' => 'Tour Packages', 'text' => 'Curated itineraries for holidays, getaways, family trips, and groups.', 'icon' => 'tour'],
                ['id' => 'travel-insurance', 'title' => 'Travel Insurance', 'text' => 'Guidance on cover that protects your trip against the unexpected.', 'icon' => 'insurance'],
                ['id' => 'study-abroad-visa', 'title' => 'Study Abroad Visa Processing', 'text' => 'Support with documentation, applications, and travel plans for study.', 'icon' => 'student'],
            ];
        @endphp

        <div style="display:grid;gap:1.1rem;" class="sm:grid-cols-2 lg:grid-cols-3">
            @foreach($homeServices as $service)
                <a href="{{ route('services') }}#{{ $service['id'] }}" class="home-service-card reveal" style="display:block;text-decoration:none;background:white;border:1px solid rgba(7,27,51,0.06);border-radius:1rem;padding:1.35rem;box-shadow:0 12px 30px rgba(7,27,51,0.04);">
                    <div style="width:2.6rem;height:2.6rem;border-radius:0.8rem;background:rgba(11,61,145,0.07);display:flex;align-items:center;justify-content:center;margin-bottom:0.9rem;color:#0B3D91;">
                        <x-service-icon name="{{ $service['icon'] }}" style="width:1.2rem;height:1.2rem;" />
                    </div>
                    <h3 style="font-size:0.95rem;font-weight:800;color:#0A1628;margin:0 0 0.45rem;line-height:1.4;">{{ $service['title'] }}</h3>
                    <p style="color:#64748b;font-size:0.82rem;line-height:1.7;margin:0;">{{ $service['text'] }}</p>
                    <span class="home-service-card__more" style="display:inline-flex;align-items:center;gap:0.35rem;margin-top:0.85rem;color:#0B3D91;font-size:0.76rem;font-weight:700;">Learn more <svg style="width:0.8rem;height:0.8rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
                </a>
            @endforeach
        </div>

        <div style="text-align:center;margin-top:2rem;" class="reveal">
            <a href="{{ route('services') }}" class="btn-primary">Explore all services</a>
        </div>
    </div>
</section>

<section class="section-padding home-journeys">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div class="home-journeys__intro reveal">
            <div style="display:inline-flex;align-items:center;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">Explore by journey</div>
            <h2 class="section-title" style="margin-bottom:0.75rem;">Different plans call for different support.</h2>
            <p style="max-width:42rem;color:#64748b;line-height:1.8;margin:0;">Start with what brings you on the move. We can help you shape the travel details around it.</p>
        </div>

        <div class="home-journeys__grid">
            <article class="home-journey-card reveal">
                <figure class="home-journey-card__image">
                    <img src="{{ asset('images/canobs/tour-bali.jpg') }}" alt="A lakeside Balinese temple surrounded by mountains and flowers" loading="lazy" width="1200" height="800">
                    <figcaption>HOLIDAYS &amp; GETAWAYS</figcaption>
                </figure>
                <div class="home-journey-card__body">
                    <h3>A break worth looking forward to</h3>
                    <p>Explore flight, hotel, and holiday planning around your destination, travel dates, and the kind of trip you have in mind.</p>
                    <a href="{{ route('services') }}">Explore holiday services <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                </div>
            </article>

            <article class="home-journey-card reveal">
                <figure class="home-journey-card__image">
                    <img src="{{ asset('images/canobs/hero-plane.jpg') }}" alt="Airplane wing above the clouds at sunset" loading="lazy" width="1600" height="1067">
                    <figcaption>FLIGHTS &amp; TRAVEL PLANNING</figcaption>
                </figure>
                <div class="home-journey-card__body">
                    <h3>Make the details easier to navigate</h3>
                    <p>Bring flight reservations, hotel bookings, visa advisory, and travel insurance into one considered plan.</p>
                    <a href="{{ route('services') }}">Explore travel services <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                </div>
            </article>

            <article class="home-journey-card reveal">
                <figure class="home-journey-card__image">
                    <img src="{{ asset('images/canobs/about-map.jpg') }}" alt="Travel map, camera, and notebook laid out for planning a trip" loading="lazy" width="1200" height="800">
                    <figcaption>STUDY &amp; BUSINESS TRAVEL</figcaption>
                </figure>
                <div class="home-journey-card__body">
                    <h3>Travel for study or opportunity</h3>
                    <p>Plan study abroad and business travel with visa guidance, flight bookings, and accommodation arranged around your schedule.</p>
                    <a href="{{ route('services') }}">Explore study and business support <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:grid;gap:2rem;align-items:center;" class="lg:grid-cols-2">
            <div class="reveal">
                <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">Why choose us</div>
                <h2 class="section-title" style="margin-bottom:1rem;">Professional support for every trip.</h2>
                <p style="color:#475569;line-height:1.85;">From visa advisory and flight bookings to hotels, airport transfers, tours, travel insurance, and study abroad support, Canobs Global Travel and Tours Limited helps individuals and businesses move confidently across borders.</p>
            </div>
            <div class="reveal" style="display:grid;gap:1rem;">
                @foreach([
                    'Tailored travel advice based on your goals, dates, and budget.',
                    'Reliable coordination for flights, accommodation, visas, and destinations.',
                    'Clear, honest guidance backed by strong local and international experience.',
                ] as $point)
                    <div style="display:flex;align-items:flex-start;gap:0.8rem;background:white;border:1px solid rgba(7,27,51,0.05);border-radius:1rem;padding:1rem 1.1rem;box-shadow:0 12px 30px rgba(7,27,51,0.04);">
                        <div style="width:2.1rem;height:2.1rem;border-radius:0.7rem;background:rgba(201,168,76,0.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#A88A3E;">
                            <svg style="width:1rem;height:1rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <p style="margin:0;color:#475569;line-height:1.7;">{{ $point }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background:#071B33;color:white;">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:grid;gap:2rem;align-items:end;margin-bottom:2.5rem;" class="lg:grid-cols-2">
            <div>
                <div style="display:inline-flex;align-items:center;background:rgba(225,192,114,0.12);border:1px solid rgba(225,192,114,0.25);color:#E1C072;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">A clearer way to travel</div>
                <h2 style="font-size:2rem;font-weight:800;line-height:1.15;margin:0;">A thoughtful plan, from first question to final booking.</h2>
            </div>
            <p style="color:rgba(255,255,255,0.72);line-height:1.8;margin:0;max-width:38rem;">Every trip starts with different priorities. We begin by understanding yours, then help you make informed choices before arrangements are confirmed.</p>
        </div>

        <div style="display:grid;gap:1.5rem;" class="md:grid-cols-3">
            @foreach([
                ['number' => '01', 'title' => 'Share your plans', 'text' => 'Tell us your destination, travel window, group size, and the kind of support you need.'],
                ['number' => '02', 'title' => 'Explore your options', 'text' => 'We discuss relevant services, requirements, available choices, and the costs or terms to consider.'],
                ['number' => '03', 'title' => 'Confirm the details', 'text' => 'Review names, dates, and arrangements. Bookings proceed only after the details and applicable terms are agreed.'],
            ] as $step)
                <div style="border-top:1px solid rgba(255,255,255,0.2);padding-top:1.2rem;">
                    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.9rem;">
                        <span style="color:#E1C072;font-size:0.78rem;font-weight:800;">{{ $step['number'] }}</span>
                        <span style="height:1px;flex:1;background:rgba(255,255,255,0.16);"></span>
                    </div>
                    <h3 style="font-size:1.05rem;font-weight:750;margin:0 0 0.55rem;">{{ $step['title'] }}</h3>
                    <p style="color:rgba(255,255,255,0.68);font-size:0.88rem;line-height:1.75;margin:0;">{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section style="background:#f8fafc;padding:3rem 1rem;">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:grid;gap:1rem;" class="md:grid-cols-3">
            @php
                $ctaCards = [
                    ['title' => 'About Us', 'text' => 'Our values and approach to travel.', 'route' => route('about'), 'image' => 'about-map.jpg'],
                    ['title' => 'Our Services', 'text' => 'Visa, flights, hotels, transfers, and more.', 'route' => route('services'), 'image' => 'hero-plane.jpg'],
                    ['title' => 'Our Commitment', 'text' => 'The standards behind every journey.', 'route' => route('commitment'), 'image' => 'beach.jpg'],
                ];
            @endphp
            @foreach($ctaCards as $card)
                <a href="{{ $card['route'] }}" class="home-page-card" style="display:grid;grid-template-columns:4.25rem minmax(0,1fr);align-items:center;gap:0.9rem;min-height:7.5rem;text-decoration:none;background:white;border-radius:0.9rem;padding:1rem;">
                    <img src="{{ asset('images/canobs/' . $card['image']) }}" alt="" aria-hidden="true" loading="lazy" style="width:4.25rem;height:4.25rem;object-fit:cover;border-radius:0.65rem;">
                    <div style="min-width:0;">
                        <h3 style="font-size:0.98rem;font-weight:800;color:#0A1628;line-height:1.3;margin:0 0 0.35rem;">{{ $card['title'] }}</h3>
                        <p style="color:#64748b;font-size:0.78rem;line-height:1.5;margin:0 0 0.5rem;">{{ $card['text'] }}</p>
                        <span style="display:inline-flex;align-items:center;gap:0.3rem;color:#0B3D91;font-weight:700;font-size:0.75rem;">Learn more <svg style="width:0.85rem;height:0.85rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:56rem;margin:0 auto;padding:0 1rem;text-align:center;">
        <div style="background:linear-gradient(135deg,#071B33,#0B3D91);border-radius:1.5rem;padding:2.4rem 1.5rem;color:white;box-shadow:0 20px 50px rgba(7,27,51,0.15);">
            <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(255,255,255,0.09);border:1px solid rgba(255,255,255,0.14);color:#E1C072;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">Start your journey</div>
            <h2 style="font-size:clamp(2rem,4vw,3rem);font-weight:800;letter-spacing:-0.03em;margin-bottom:1rem;">Let’s plan the next step for you.</h2>
            <p style="color:rgba(255,255,255,0.78);line-height:1.8;max-width:40rem;margin:0 auto 1.75rem;">Tell us where you want to go and what you need, and we will guide you with the right travel support and advice.</p>
            <a href="{{ route('contact') }}" class="btn-gold">Book a Consultation</a>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .home-hero__overlay {
        background: linear-gradient(90deg, rgba(7,27,51,0.86) 0%, rgba(7,27,51,0.72) 45%, rgba(7,27,51,0.35) 100%);
    }

    .home-service-card { transition: box-shadow 0.2s ease, border-color 0.2s ease; }
    .home-service-card:hover { border-color: rgba(11,61,145,0.18) !important; box-shadow: 0 18px 40px rgba(7,27,51,0.09) !important; }
    .home-service-card:hover .home-service-card__more { color: #072961; }

    @media (max-width: 640px) {
        .home-hero__overlay {
            background: linear-gradient(180deg, rgba(7,27,51,0.72), rgba(7,27,51,0.86) 58%, #071B33 100%);
        }
    }
</style>
@endpush
