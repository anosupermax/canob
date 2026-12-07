@extends('layouts.app')

@section('title', 'Our Services | Canobs Global Travel and Tours Limited')
@section('meta_description', 'Explore Canobs Global Travel and Tours Limited services, including visa advisory, flight reservations, hotel bookings, airport transfers, tour packages, travel insurance, and study abroad visa processing.')

@section('content')
<section id="top" class="page-hero page-hero--services" style="--page-hero-image:url('{{ asset('images/canobs/hero-plane.jpg') }}');">
    <div class="page-hero__inner">
        <div class="page-hero__eyebrow">Travel solutions</div>
        <h1 class="page-hero__title">Services tailored to your journey</h1>
        <p class="page-hero__copy">Whether you are travelling for leisure, study, business, or family reasons, we provide practical travel support from first enquiry to arrival.</p>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="text-align:center;margin-bottom:2.5rem;" class="reveal">
            <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">Our core services</div>
            <h2 class="section-title">Travel solutions built around you</h2>
            <p class="section-subtitle" style="margin-left:auto;margin-right:auto;">From consultation to destination, we cover the details that matter.</p>
        </div>

        @php
            $coreServices = [
                ['title' => 'Flight Reservations & Bookings', 'desc' => 'Reliable domestic and international flight reservations matched to your schedule, route, and budget.', 'icon' => 'flight'],
                ['title' => 'Visa Advisory Services', 'desc' => 'Practical guidance on visa requirements, documentation, and application steps for your destination.', 'icon' => 'visa'],
                ['title' => 'Hotel Reservations', 'desc' => 'Comfortable hotel and accommodation options selected around your destination, dates, and budget.', 'icon' => 'hotel'],
                ['title' => 'Airport Transfers', 'desc' => 'Convenient airport pickup and drop-off arrangements to keep your journey smooth from arrival to departure.', 'icon' => 'transfer'],
                ['title' => 'Tour Packages', 'desc' => 'Curated local and international tour packages for memorable holidays, getaways, and group trips.', 'icon' => 'tour'],
                ['title' => 'Travel Insurance', 'desc' => 'Travel insurance guidance to help protect your trip against unexpected disruptions and emergencies.', 'icon' => 'insurance'],
                ['title' => 'Study Abroad Visa Processing', 'desc' => 'End-to-end support with study abroad visa processing, from documentation to application submission.', 'icon' => 'student'],
            ];
        @endphp

        <div style="display:grid;gap:1.25rem;" class="sm:grid-cols-2 lg:grid-cols-3">
            @foreach($coreServices as $service)
                <div class="reveal" style="background:white;border:1px solid rgba(7,27,51,0.06);border-radius:1.2rem;padding:1.5rem;box-shadow:0 16px 35px rgba(7,27,51,0.04);">
                    <div style="width:3rem;height:3rem;border-radius:0.9rem;background:rgba(11,61,145,0.07);display:flex;align-items:center;justify-content:center;margin-bottom:1rem;color:#0B3D91;">
                        <x-service-icon name="{{ $service['icon'] }}" style="width:1.35rem;height:1.35rem;" />
                    </div>
                    <h3 style="font-size:1rem;font-weight:700;color:#0A1628;margin-bottom:0.55rem;line-height:1.4;">{{ $service['title'] }}</h3>
                    <p style="color:#64748b;font-size:0.8rem;line-height:1.7;margin:0;">{{ $service['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding" style="background:#f8fafc;">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="max-width:44rem;margin-bottom:2rem;">
            <div style="display:inline-flex;align-items:center;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">Find your starting point</div>
            <h2 class="section-title" style="margin-bottom:0.8rem;">Support matched to the reason you’re travelling.</h2>
            <p style="color:#64748b;line-height:1.8;margin:0;">Not sure which service fits? Start with your travel purpose and we can help you identify the details to consider.</p>
        </div>

        <div style="display:grid;gap:1rem;" class="md:grid-cols-3">
            @foreach([
                ['title' => 'Holiday and family trips', 'services' => 'Flight bookings, hotel reservations, tour packages, airport transfers, and travel insurance.', 'image' => 'tour-bali.jpg'],
                ['title' => 'Study and international moves', 'services' => 'Study abroad visa processing, flight bookings, and travel coordination.', 'image' => 'about-map.jpg'],
                ['title' => 'Business and corporate travel', 'services' => 'Visa advisory, flight bookings, hotel reservations, and airport transfers for business trips.', 'image' => 'hero-plane.jpg'],
            ] as $journey)
                <article style="background:white;border:1px solid rgba(7,27,51,0.07);border-radius:0.9rem;overflow:hidden;">
                    <img src="{{ asset('images/canobs/' . $journey['image']) }}" alt="" aria-hidden="true" loading="lazy" style="display:block;width:100%;height:9rem;object-fit:cover;">
                    <div style="padding:1.2rem 1.25rem 1.3rem;">
                        <h3 style="font-size:1rem;font-weight:800;color:#0A1628;margin:0 0 0.45rem;">{{ $journey['title'] }}</h3>
                        <p style="font-size:0.84rem;color:#64748b;line-height:1.7;margin:0;">{{ $journey['services'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="display:flex;align-items:flex-start;gap:0.8rem;margin-top:1.25rem;padding:1rem 1.1rem;border-left:3px solid #C9A84C;background:white;">
            <svg style="width:1.1rem;height:1.1rem;flex-shrink:0;color:#A88A3E;margin-top:0.1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p style="font-size:0.82rem;color:#475569;line-height:1.7;margin:0;"><strong style="color:#0A1628;">A note on applications:</strong> Visa, immigration, and admission decisions are made by the relevant authorities and institutions. We provide guidance and application assistance, but cannot guarantee outcomes or processing times.</p>
        </div>
    </div>
</section>

<section class="section-padding" style="background:#f8fafc;">
    <div style="max-width:64rem;margin:0 auto;padding:0 1rem;text-align:center;">
        <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(201,168,76,0.11);color:#A88A3E;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">Need something specific?</div>
        <h2 class="section-title" style="margin-bottom:1rem;">Tell us what you need and we’ll match you to the right solution.</h2>
        <p style="color:#475569;line-height:1.85;margin-bottom:2rem;">We support both individual travellers and corporate clients with practical, dependable plans that fit their timelines, budgets, and destinations.</p>
        <a href="{{ route('contact') }}" class="btn-primary">Request a consultation</a>
    </div>
</section>
@endsection
