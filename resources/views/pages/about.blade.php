@extends('layouts.app')

@section('title', 'About Us | Canobs Global Travel and Tours Limited')
@section('meta_description', 'Learn more about Canobs Global Travel and Tours Limited, our values, travel approach, and commitment to dependable travel support.')

@section('content')
<section id="top" class="page-hero page-hero--about" style="--page-hero-image:url('{{ asset('images/canobs/about-map.jpg') }}');">
    <div class="page-hero__inner">
        <div class="page-hero__eyebrow">Who we are</div>
        <h1 class="page-hero__title">A Travel Partner You Can Trust</h1>
        <p class="page-hero__copy">Canobs Global Travel and Tours Limited is a Nigerian travel and tourism company committed to dependable, professional, and customer-focused travel support.</p>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:grid;gap:3rem;align-items:center;" class="lg:grid-cols-2">
            <div class="reveal">
                <div class="about-main" style="position:relative;border-radius:1.5rem;overflow:hidden;box-shadow:0 30px 70px rgba(7,27,51,0.18);">
                    <img class="about-image" src="{{ asset('images/canobs/tour-bali.jpg') }}" alt="Temple beside a lake in Bali" style="width:100%;object-fit:cover;display:block;">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(7,27,51,0.42),transparent 55%);"></div>
                </div>
            </div>

            <div class="reveal">
                <h2 class="section-title" style="margin-bottom:1.25rem;">Built around professionalism, transparency, and service.</h2>
                <p style="color:#475569;line-height:1.85;margin-bottom:1rem;">Canobs Global Travel and Tours Limited is duly registered and incorporated in Nigeria and has built a reputation for helping individuals, families, businesses, and organisations plan and execute travel with confidence.</p>
                <p style="color:#475569;line-height:1.85;margin-bottom:1rem;">Our work is shaped by a strong commitment to quality. We help our clients with visa advisory, flight reservations, hotel bookings, airport transfers, tour packages, travel insurance, study abroad visa processing, and end-to-end travel coordination.</p>
                <p style="color:#475569;line-height:1.85;margin-bottom:2rem;">At every stage, we focus on reliability, service excellence, and clear communication so our clients can make informed decisions and enjoy a smooth travel experience.</p>

                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                    @foreach(['Professionalism', 'Transparency', 'Integrity', 'Efficiency', 'Customer Satisfaction'] as $value)
                        <span style="display:inline-flex;align-items:center;gap:0.35rem;background:#f8fafc;border:1px solid rgba(7,27,51,0.06);border-radius:9999px;padding:0.42rem 0.75rem;font-size:0.72rem;font-weight:600;color:#334155;">
                            <svg style="width:0.8rem;height:0.8rem;color:#C9A84C;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $value }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background:#f8fafc;">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="text-align:center;margin-bottom:2.5rem;" class="reveal">
            <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">Our Purpose</div>
            <h2 class="section-title">The vision and mission behind our work</h2>
        </div>

        <div style="display:grid;gap:1.5rem;" class="md:grid-cols-2">
            <div class="reveal" style="position:relative;overflow:hidden;background:linear-gradient(160deg,#071B33 0%,#0A2540 55%,#0B3D91 100%);border-radius:1.5rem;padding:2.5rem;color:white;">
                <div style="position:absolute;top:-4rem;right:-4rem;width:12rem;height:12rem;border-radius:50%;background:rgba(201,168,76,0.1);"></div>
                <div style="position:relative;z-index:1;">
                    <div style="width:3.4rem;height:3.4rem;border-radius:0.9rem;background:rgba(201,168,76,0.14);display:flex;align-items:center;justify-content:center;color:#E1C072;margin-bottom:1.4rem;">
                        <svg style="width:1.6rem;height:1.6rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <div style="font-size:0.72rem;letter-spacing:0.18em;text-transform:uppercase;color:#E1C072;font-weight:700;margin-bottom:0.65rem;">Our Vision</div>
                    <p style="color:rgba(255,255,255,0.82);font-size:1.02rem;line-height:1.85;">To become a trusted and recognised name in the global travel and tourism industry, connecting people, businesses, and opportunities across borders.</p>
                </div>
            </div>

            <div class="reveal" style="position:relative;overflow:hidden;background:white;border-radius:1.5rem;padding:2.5rem;border:1px solid rgba(7,27,51,0.06);box-shadow:0 15px 40px rgba(7,27,51,0.05);">
                <div style="position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#C9A84C,#0B3D91);"></div>
                <div style="width:3.4rem;height:3.4rem;border-radius:0.9rem;background:rgba(11,61,145,0.07);display:flex;align-items:center;justify-content:center;color:#0B3D91;margin-bottom:1.4rem;">
                    <svg style="width:1.6rem;height:1.6rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                </div>
                <div style="font-size:0.72rem;letter-spacing:0.18em;text-transform:uppercase;color:#A88A3E;font-weight:700;margin-bottom:0.65rem;">Our Mission</div>
                <p style="color:#475569;font-size:1.02rem;line-height:1.85;">To simplify international and domestic travel by providing dependable, affordable, and professional travel services while maintaining the highest standards of customer service and business integrity.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="max-width:44rem;margin-bottom:2rem;">
            <div style="display:inline-flex;align-items:center;background:rgba(201,168,76,0.12);color:#876C31;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">Who we work with</div>
            <h2 class="section-title" style="margin-bottom:0.8rem;">Different journeys. One considered approach.</h2>
            <p style="color:#64748b;line-height:1.8;margin:0;">We adapt our guidance to the purpose of the trip, the people travelling, and the practical details involved.</p>
        </div>

        <div style="display:grid;gap:1rem;" class="md:grid-cols-3">
            @foreach([
                ['title' => 'Leisure and family travel', 'text' => 'Coordinate flights, accommodation, airport transfers, and tour planning around your destination, travel dates, and the people going with you.'],
                ['title' => 'Study and international travel', 'text' => 'Get organised support with study abroad visa processing, flight bookings, and the travel arrangements around your plans.'],
                ['title' => 'Business and corporate travel', 'text' => 'Plan business trips with visa advisory, flight bookings, hotel reservations, and airport transfers.'],
            ] as $audience)
                <article style="border-left:3px solid #C9A84C;background:#f8fafc;padding:1.25rem 1.3rem;">
                    <h3 style="font-size:1rem;font-weight:800;color:#0A1628;margin:0 0 0.5rem;">{{ $audience['title'] }}</h3>
                    <p style="font-size:0.86rem;color:#64748b;line-height:1.75;margin:0;">{{ $audience['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:56rem;margin:0 auto;padding:0 1rem;text-align:center;">
        <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(201,168,76,0.11);color:#A88A3E;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">We believe</div>
        <h2 class="section-title" style="margin-bottom:1rem;">Every journey should feel clear, safe, and well-planned.</h2>
        <p style="color:#475569;line-height:1.85;margin-bottom:2rem;">That is why we make every enquiry personal, every recommendation practical, and every itinerary a little easier to trust.</p>
        <a href="{{ route('contact') }}" class="btn-primary">Talk to our travel team</a>
    </div>
</section>
@endsection
