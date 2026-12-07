@extends('layouts.app')

@section('title', 'Our Services | Canobs Global Travel and Tours Limited')
@section('meta_description', 'Explore Canobs Global Travel and Tours Limited services in detail: visa advisory, flight reservations, hotel bookings, airport transfers, tour packages, travel insurance, and study abroad visa processing.')
@section('meta_keywords', 'visa advisory Nigeria, flight reservations, hotel bookings, airport transfers, tour packages, travel insurance, study abroad visa processing, Canobs Global Travel')

@section('content')
<section id="top" class="page-hero page-hero--services" style="--page-hero-image:url('{{ asset('images/canobs/hero-plane.jpg') }}');">
    <div class="page-hero__inner">
        <div class="page-hero__eyebrow">Travel solutions</div>
        <h1 class="page-hero__title">Services tailored to your journey</h1>
        <p class="page-hero__copy">Whether you are travelling for leisure, study, business, or family reasons, we provide practical travel support from your first enquiry to your arrival and beyond.</p>
    </div>
</section>

@php
    $services = [
        [
            'id' => 'visa-advisory',
            'title' => 'Visa Advisory Services',
            'icon' => 'visa',
            'short' => 'Understand the requirements, documents, and steps for your destination before you apply.',
            'tagline' => 'Know what is required before you apply.',
            'paragraphs' => [
                'Visa requirements vary by destination and can change with little notice. We help you identify the visa category that matches your trip, understand the documents usually required, and prepare an application that is consistent and complete.',
                'Our advisory covers document checklists, application forms, appointment guidance, and the supporting information embassies commonly ask for. We also help you plan your travel dates realistically around expected processing times.',
            ],
            'items' => [
                'Destination-specific visa requirement checks',
                'Document checklist preparation and review',
                'Application form and appointment guidance',
                'Supporting letters and itinerary coordination',
                'Practical timeline planning',
            ],
            'note' => 'Visa decisions are made solely by the relevant embassy or immigration authority.',
        ],
        [
            'id' => 'flight-reservations',
            'title' => 'Flight Reservations & Bookings',
            'icon' => 'flight',
            'short' => 'Compare domestic and international flight options that fit your dates, route, and budget.',
            'tagline' => 'The right route at the right fare.',
            'paragraphs' => [
                'We help you compare domestic and international flight options across airlines, routes, and schedules. Whether you need a one-way ticket, a return trip, or a multi-city itinerary, we look for a balance of convenience, baggage allowance, and budget.',
                'Our team guides you through the details that affect your booking, including connection times, fare conditions, and change rules, and we coordinate ticketing and confirmation once you are ready to proceed.',
            ],
            'items' => [
                'Domestic and international fare comparisons',
                'One-way, return, and multi-city itineraries',
                'Family, group, and business bookings',
                'Baggage and connection guidance',
                'Ticketing and confirmation support',
            ],
            'note' => 'Fares and seats change frequently. Bookings are confirmed once payment and airline conditions are met.',
        ],
        [
            'id' => 'hotel-reservations',
            'title' => 'Hotel Reservations',
            'icon' => 'hotel',
            'short' => 'Find hotels and stays matched to your destination, travel style, and budget.',
            'tagline' => 'A comfortable base for every trip.',
            'paragraphs' => [
                'Choosing the right place to stay is about more than price. We help you compare hotels, apartments, and resorts by location, room type, facilities, and budget, so your accommodation supports the way you want to travel.',
                'We explain what each rate includes, such as breakfast, taxes, and cancellation terms, and coordinate the confirmation and any special requests with the property.',
            ],
            'items' => [
                'Hotels, apartments, and resorts',
                'Location, budget, and facility matching',
                'Room type and occupancy guidance',
                'Refundable and non-refundable rate options',
                'Booking confirmations and special requests',
            ],
        ],
        [
            'id' => 'airport-transfers',
            'title' => 'Airport Transfers',
            'icon' => 'transfer',
            'short' => 'Arrange reliable airport pickups and drop-offs that fit your flight schedule.',
            'tagline' => 'A smooth start and finish to your journey.',
            'paragraphs' => [
                'Airport transfers take the uncertainty out of arriving in a new place. We arrange pickups and drop-offs for individuals, families, and groups, with private or shared options depending on your destination and preferences.',
                'We coordinate your flight details with the transfer provider, share clear meeting instructions, and help you adjust arrangements if your schedule changes.',
            ],
            'items' => [
                'Arrival and departure transfers',
                'Private and shared transfer options',
                'Flight monitoring and meeting instructions',
                'Group and family transfer arrangements',
                'Support with schedule changes where possible',
            ],
            'note' => 'Transfer availability and vehicle options vary by destination.',
        ],
        [
            'id' => 'tour-packages',
            'title' => 'Tour Packages',
            'icon' => 'tour',
            'short' => 'Explore curated holidays and getaways with clear inclusions and a planned itinerary.',
            'tagline' => 'Well-planned trips, clearly presented.',
            'paragraphs' => [
                'Our tour packages are built around the kind of trip you have in mind, whether that is a short city break, a family holiday, a honeymoon, or a group adventure. We help you compare destinations, activities, and travel dates before finalising a plan.',
                'Each package is presented with clear inclusions and exclusions, so you know what is covered and what remains flexible. We can also coordinate flights, hotels, and airport transfers around your itinerary.',
            ],
            'items' => [
                'Local and international tour packages',
                'Itinerary planning and activity suggestions',
                'Family, couple, and group holidays',
                'Clear inclusions and exclusions',
                'Coordination with flights, hotels, and transfers',
            ],
        ],
        [
            'id' => 'travel-insurance',
            'title' => 'Travel Insurance',
            'icon' => 'insurance',
            'short' => 'Get guidance on cover that protects your trip against unexpected events.',
            'tagline' => 'Protection for the unexpected.',
            'paragraphs' => [
                'Travel insurance adds a layer of protection when plans do not go as expected. We help you understand the types of cover available and choose a policy that suits your destination, itinerary, and the needs of everyone travelling.',
                'Policies are issued by licensed insurance providers and are subject to their terms and exclusions. We explain the key conditions and help you gather the information needed to arrange cover.',
            ],
            'items' => [
                'Guidance on medical and trip protection cover',
                'Options for delays, cancellation, and baggage',
                'Policy terms and exclusion explanations',
                'Help with policy documentation',
                'Claims information support',
            ],
            'note' => 'Insurance is provided by licensed insurers; claims are assessed under the policy terms.',
        ],
        [
            'id' => 'study-abroad-visa',
            'title' => 'Study Abroad Visa Processing',
            'icon' => 'student',
            'short' => 'Prepare a complete study visa application with support from documents to submission.',
            'tagline' => 'Support for your study journey abroad.',
            'paragraphs' => [
                'A study abroad application involves academic, financial, and travel details that all need to line up. We support students and families through the visa side of the process, from understanding the requirements to preparing a complete application.',
                'Our team helps with document checklists, financial evidence, forms, and appointment steps, then coordinates the flights and accommodation around your study start date.',
            ],
            'items' => [
                'Study visa category and requirement guidance',
                'Documentation and financial evidence checklists',
                'Application form and appointment support',
                'Flight and accommodation planning',
                'Pre-departure travel coordination',
            ],
            'note' => 'Admission decisions are made by institutions; visa decisions are made by the relevant authorities.',
        ],
    ];
@endphp

<section class="section-padding">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="text-align:center;margin-bottom:2.5rem;" class="reveal">
            <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">Our core services</div>
            <h2 class="section-title">Travel solutions built around you</h2>
            <p class="section-subtitle" style="margin-left:auto;margin-right:auto;">Seven practical services that work on their own or together, from the first question to the final booking.</p>
        </div>

        <div style="display:grid;gap:1.25rem;" class="sm:grid-cols-2 lg:grid-cols-3">
            @foreach($services as $service)
                <a href="#{{ $service['id'] }}" class="reveal service-card" style="display:block;text-decoration:none;background:white;border:1px solid rgba(7,27,51,0.06);border-radius:1.2rem;padding:1.5rem;box-shadow:0 16px 35px rgba(7,27,51,0.04);">
                    <div style="width:3rem;height:3rem;border-radius:0.9rem;background:rgba(11,61,145,0.07);display:flex;align-items:center;justify-content:center;margin-bottom:1rem;color:#0B3D91;">
                        <x-service-icon name="{{ $service['icon'] }}" style="width:1.35rem;height:1.35rem;" />
                    </div>
                    <h3 style="font-size:1rem;font-weight:700;color:#0A1628;margin-bottom:0.55rem;line-height:1.4;">{{ $service['title'] }}</h3>
                    <p style="color:#64748b;font-size:0.82rem;line-height:1.7;margin:0;">{{ $service['short'] }}</p>
                    <span class="service-card__more">Explore this service <svg style="width:0.85rem;height:0.85rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section id="service-details" class="section-padding" style="background:#f8fafc;">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="max-width:46rem;margin-bottom:2.25rem;" class="reveal">
            <div style="display:inline-flex;align-items:center;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">A closer look</div>
            <h2 class="section-title" style="margin-bottom:0.8rem;">What each service includes.</h2>
            <p style="color:#64748b;line-height:1.8;margin:0;">Here is a practical breakdown of how we support you, what we help you prepare, and the details worth knowing before you confirm a booking or submit an application.</p>
        </div>

        <div style="display:grid;gap:1.25rem;">
            @foreach($services as $service)
                <article id="{{ $service['id'] }}" class="reveal" style="background:white;border:1px solid rgba(7,27,51,0.07);border-radius:1.2rem;padding:1.6rem 1.5rem;box-shadow:0 12px 30px rgba(7,27,51,0.03);">
                    <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:1.1rem;">
                        <div style="width:3rem;height:3rem;border-radius:0.9rem;background:rgba(11,61,145,0.07);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#0B3D91;">
                            <x-service-icon name="{{ $service['icon'] }}" style="width:1.35rem;height:1.35rem;" />
                        </div>
                        <div>
                            <h3 style="font-size:1.1rem;font-weight:800;color:#0A1628;margin:0 0 0.3rem;line-height:1.35;">{{ $service['title'] }}</h3>
                            <p style="font-size:0.82rem;color:#A88A3E;font-weight:600;margin:0;">{{ $service['tagline'] }}</p>
                        </div>
                    </div>

                    <div style="max-width:70ch;">
                        @foreach($service['paragraphs'] as $paragraph)
                            <p style="color:#475569;font-size:0.9rem;line-height:1.85;margin:0 0 0.85rem;">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <ul style="list-style:none;padding:0;margin:1rem 0 0;display:grid;gap:0.6rem;" class="sm:grid-cols-2">
                        @foreach($service['items'] as $item)
                            <li style="display:flex;align-items:flex-start;gap:0.55rem;color:#334155;font-size:0.85rem;line-height:1.6;">
                                <svg style="width:0.95rem;height:0.95rem;flex-shrink:0;color:#0B3D91;margin-top:0.18rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>

                    @if(!empty($service['note']))
                        <p style="display:flex;align-items:flex-start;gap:0.5rem;margin:1.1rem 0 0;padding:0.7rem 0.85rem;background:#f8fafc;border-left:3px solid #C9A84C;color:#64748b;font-size:0.78rem;line-height:1.6;">
                            <svg style="width:0.9rem;height:0.9rem;flex-shrink:0;color:#A88A3E;margin-top:0.15rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $service['note'] }}</span>
                        </p>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:grid;gap:2rem;align-items:center;" class="lg:grid-cols-2">
            <div class="reveal">
                <div style="display:inline-flex;align-items:center;background:rgba(201,168,76,0.12);color:#876C31;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">Getting started</div>
                <h2 class="section-title" style="margin-bottom:0.9rem;">A few details help us move faster.</h2>
                <p style="color:#475569;line-height:1.85;margin:0 0 1rem;">You do not need everything ready before you contact us, but the more we know about your plans, the quicker we can suggest the right options and explain what each one requires.</p>
                <p style="color:#64748b;line-height:1.8;margin:0;">Send what you have through the enquiry form, and we will guide you through the rest.</p>
            </div>
            <div class="reveal" style="background:white;border:1px solid rgba(7,27,51,0.07);border-radius:1.2rem;padding:1.5rem;box-shadow:0 16px 40px rgba(7,27,51,0.05);">
                <ul style="list-style:none;padding:0;margin:0;display:grid;gap:0.85rem;">
                    @foreach([
                        'Passport details for every traveller',
                        'Destination and preferred travel dates',
                        'Number of travellers and room requirements',
                        'Any visa or study documents already prepared',
                        'A budget range and how flexible it is',
                        'Questions or special requests you have',
                    ] as $item)
                        <li style="display:flex;align-items:flex-start;gap:0.6rem;color:#334155;font-size:0.88rem;line-height:1.6;">
                            <span style="width:1.35rem;height:1.35rem;border-radius:50%;background:rgba(11,61,145,0.08);color:#0B3D91;display:grid;place-items:center;flex-shrink:0;">
                                <svg style="width:0.7rem;height:0.7rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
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

<section class="section-padding">
    <div style="max-width:64rem;margin:0 auto;padding:0 1rem;">
        <div style="max-width:44rem;margin-bottom:1.75rem;" class="reveal">
            <div style="display:inline-flex;align-items:center;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">Questions, answered</div>
            <h2 class="section-title">Good to know before you book.</h2>
        </div>
        <div style="display:grid;gap:0.75rem;">
            @foreach([
                ['q' => 'How early should I start planning?', 'a' => 'For flights and hotels, earlier is usually better, especially during peak travel periods. For visas and study abroad applications, start as soon as your plans are clear so there is time to gather documents, attend appointments, and respond to any requests.'],
                ['q' => 'Can you guarantee visa approval or admission?', 'a' => 'No. Visa and admission decisions are made by embassies, immigration authorities, and institutions. We provide guidance and application support, but outcomes and processing times are outside our control.'],
                ['q' => 'Can I use just one service?', 'a' => 'Yes. Each service can be arranged on its own. Many clients combine flights, hotels, transfers, and visa support for a more coordinated trip.'],
                ['q' => 'Do I need travel insurance?', 'a' => 'We recommend it for every trip, and some destinations require proof of cover. We can explain the options and help you arrange a policy through a licensed insurer.'],
                ['q' => 'What happens if my plans change?', 'a' => 'Changes and cancellations depend on the rules of the airline, hotel, or other supplier involved. We explain the applicable conditions before you confirm and help you explore the available options.'],
                ['q' => 'How do I get a quote?', 'a' => 'Send us your destination, travel dates, number of travellers, and the service you need through our contact form. We will respond with the options and costs to consider.'],
            ] as $faq)
                <details class="faq-item" style="background:white;padding:1rem 1.15rem;">
                    <summary style="cursor:pointer;color:#0A1628;font-weight:700;font-size:0.92rem;">{{ $faq['q'] }}</summary>
                    <p style="color:#64748b;font-size:0.86rem;line-height:1.75;margin:0.8rem 0 0;">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding" style="background:#f8fafc;">
    <div style="max-width:64rem;margin:0 auto;padding:0 1rem;text-align:center;">
        <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(201,168,76,0.11);color:#A88A3E;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">Need something specific?</div>
        <h2 class="section-title" style="margin-bottom:1rem;">Tell us what you need and we’ll match you to the right solution.</h2>
        <p style="color:#475569;line-height:1.85;margin-bottom:2rem;">We support individual travellers, families, and corporate clients with practical, dependable plans that fit their timelines, budgets, and destinations.</p>
        <a href="{{ route('contact') }}" class="btn-primary">Request a consultation</a>
    </div>
</section>
@endsection

@push('styles')
<style>
    #service-details article { scroll-margin-top: 6.5rem; }
    .service-card { transition: box-shadow 0.2s ease, border-color 0.2s ease; }
    .service-card:hover { border-color: rgba(11,61,145,0.18) !important; box-shadow: 0 20px 45px rgba(7,27,51,0.09) !important; }
    .service-card__more { display: inline-flex; align-items: center; gap: 0.35rem; margin-top: 0.95rem; color: #0B3D91; font-size: 0.78rem; font-weight: 700; }
    .service-card:hover .service-card__more { color: #072961; }
</style>
@endpush
