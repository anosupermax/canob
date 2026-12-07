@extends('layouts.app')

@section('title', 'Contact Us | Canobs Global Travel and Tours Limited')
@section('meta_description', 'Contact Canobs Global Travel and Tours Limited to start planning your visa, flight, hotel, airport transfer, tour, travel insurance, or study abroad support.')

@section('content')
<section id="top" class="page-hero page-hero--contact" style="--page-hero-image:url('{{ asset('images/canobs/hero-plane.jpg') }}');">
    <div class="page-hero__inner">
        <div class="page-hero__eyebrow">Contact</div>
        <h1 class="page-hero__title">Let’s plan your next journey</h1>
        <p class="page-hero__copy">Tell us where you want to go and what you need, and our travel team will guide you with the right support and advice.</p>
    </div>
</section>

<section class="section-padding" style="background:#f8fafc;">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:grid;gap:3rem;align-items:start;" class="lg:grid-cols-2">
            <div class="reveal">
                <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(201,168,76,0.11);color:#A88A3E;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1.25rem;">How we help</div>
                <h2 class="section-title" style="margin-bottom:1.25rem;">Travel support designed around your goals.</h2>
                <p style="color:#475569;line-height:1.85;margin-bottom:2rem;">Whether you are travelling for business, study, leisure, or a family holiday, we help you prepare with confidence and clarity.</p>

                <div style="display:flex;flex-direction:column;gap:1rem;">
                    @php
                        $contactPoints = [
                            ['title' => 'Personalised travel support', 'text' => 'Solutions tailored to your destination, budget, and schedule.'],
                            ['title' => 'Professional guidance', 'text' => 'Clear advice on visas, flights, accommodation, and documentation.'],
                            ['title' => 'End-to-end coordination', 'text' => 'From the first enquiry to your arrival, we stay with you.'],
                        ];
                    @endphp
                    @foreach($contactPoints as $point)
                        <div style="display:flex;align-items:flex-start;gap:0.85rem;background:white;border:1px solid rgba(7,27,51,0.05);border-radius:0.9rem;padding:1rem;">
                            <div style="width:2.2rem;height:2.2rem;border-radius:0.6rem;background:rgba(11,61,145,0.07);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#0B3D91;">
                                <svg style="width:1rem;height:1rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <div style="font-size:0.85rem;font-weight:700;color:#0A1628;margin-bottom:0.2rem;">{{ $point['title'] }}</div>
                                <div style="font-size:0.78rem;color:#64748b;line-height:1.6;">{{ $point['text'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:1.5rem;padding:1.1rem 1.2rem;background:white;border-left:3px solid #C9A84C;">
                    <h3 style="font-size:0.9rem;font-weight:800;color:#0A1628;margin:0 0 0.45rem;">A few details help us guide you</h3>
                    <p style="font-size:0.82rem;color:#64748b;line-height:1.7;margin:0;">Include your destination, approximate travel dates, number of travellers, and the service you’re interested in. You can share any other questions in the message field.</p>
                </div>
            </div>

            <div class="reveal">
                <form action="{{ route('enquiry.store') }}" method="POST" class="contact-form-panel" style="background:white;border-radius:1.25rem;box-shadow:0 20px 60px rgba(7,27,51,0.08);border:1px solid rgba(7,27,51,0.06);">
                    @csrf
                    <h3 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin-bottom:0.35rem;">Send a travel enquiry</h3>
                    <p style="color:#64748b;font-size:0.84rem;line-height:1.65;margin-bottom:1.5rem;">Share a few details and our team can review the right next steps with you. Submitting an enquiry does not confirm a booking.</p>

                    @if(session('success'))
                        <div class="alert-success" style="margin-bottom:1.25rem;">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert-error" style="margin-bottom:1.25rem;">
                            <ul style="list-style:disc;padding-left:1rem;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" style="margin-bottom:1rem;">
                        <div>
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" class="form-input" required placeholder="e.g., Amina Hassan">
                        </div>
                        <div>
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-input" required placeholder="e.g., amina@email.com">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" style="margin-bottom:1rem;">
                        <div>
                            <label for="phone" class="form-label">Phone / WhatsApp</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" class="form-input" placeholder="e.g., +234 800 000 0000">
                        </div>
                        <div>
                            <label for="preferred_country" class="form-label">Destination of Interest</label>
                            <input type="text" name="preferred_country" id="preferred_country" value="{{ old('preferred_country') }}" class="form-input" placeholder="e.g., United Kingdom, Dubai">
                        </div>
                    </div>

                    <div style="margin-bottom:1rem;">
                        <label for="preferred_course" class="form-label">Service Needed *</label>
                        <select name="preferred_course" id="preferred_course" class="form-input" required>
                            <option value="">Select a service</option>
                            <option value="Flight Reservations and Bookings" {{ old('preferred_course') === 'Flight Reservations and Bookings' ? 'selected' : '' }}>Flight Reservations and Bookings</option>
                            <option value="Visa Advisory Services" {{ old('preferred_course') === 'Visa Advisory Services' ? 'selected' : '' }}>Visa Advisory Services</option>
                            <option value="Hotel Reservations" {{ old('preferred_course') === 'Hotel Reservations' ? 'selected' : '' }}>Hotel Reservations</option>
                            <option value="Airport Transfers" {{ old('preferred_course') === 'Airport Transfers' ? 'selected' : '' }}>Airport Transfers</option>
                            <option value="Tour Packages" {{ old('preferred_course') === 'Tour Packages' ? 'selected' : '' }}>Tour Packages</option>
                            <option value="Travel Insurance" {{ old('preferred_course') === 'Travel Insurance' ? 'selected' : '' }}>Travel Insurance</option>
                            <option value="Study Abroad Visa Processing" {{ old('preferred_course') === 'Study Abroad Visa Processing' ? 'selected' : '' }}>Study Abroad Visa Processing</option>
                            <option value="Other Travel Service" {{ old('preferred_course') === 'Other Travel Service' ? 'selected' : '' }}>Other Travel Service</option>
                        </select>
                    </div>

                    <div style="margin-bottom:1.5rem;">
                        <label for="message" class="form-label">Tell Us About Your Travel Plans</label>
                        <textarea name="message" id="message" rows="4" class="form-input" placeholder="Tell us about your destination, travel dates, budget, or any questions...">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="btn-gold" style="width:100%;">
                        Send Travel Enquiry
                        <svg style="width:1.1rem;height:1.1rem;margin-left:0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>

                    <p style="color:#94a3b8;font-size:0.72rem;margin-top:0.85rem;text-align:center;">
                        By submitting, you agree to our <a href="{{ route('privacy') }}" style="color:#0B3D91;font-weight:600;text-decoration:none;">Privacy Policy</a>.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:64rem;margin:0 auto;padding:0 1rem;">
        <div style="max-width:44rem;margin-bottom:1.75rem;">
            <div style="display:inline-flex;align-items:center;background:rgba(11,61,145,0.08);color:#0B3D91;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">Helpful to know</div>
            <h2 class="section-title">Before you send your enquiry</h2>
        </div>
        <div style="display:grid;gap:0.75rem;">
            <details class="faq-item" style="background:white;padding:1rem 1.15rem;">
                <summary style="cursor:pointer;color:#0A1628;font-weight:700;font-size:0.92rem;">Does this form confirm a booking?</summary>
                <p style="color:#64748b;font-size:0.86rem;line-height:1.75;margin:0.8rem 0 0;">No. It starts a conversation about your plans. Any booking is subject to availability, confirmation of details, required information, payment, and the applicable supplier terms.</p>
            </details>
            <details class="faq-item" style="background:white;padding:1rem 1.15rem;">
                <summary style="cursor:pointer;color:#0A1628;font-weight:700;font-size:0.92rem;">Can visa or admission outcomes be guaranteed?</summary>
                <p style="color:#64748b;font-size:0.86rem;line-height:1.75;margin:0.8rem 0 0;">No. Decisions are made by the relevant embassy, immigration authority, or educational institution. Canobs can provide guidance and application support, but cannot guarantee approval or processing times.</p>
            </details>
            <details class="faq-item" style="background:white;padding:1rem 1.15rem;">
                <summary style="cursor:pointer;color:#0A1628;font-weight:700;font-size:0.92rem;">What should I include in my message?</summary>
                <p style="color:#64748b;font-size:0.86rem;line-height:1.75;margin:0.8rem 0 0;">A destination, approximate dates, number of travellers, and the service you need are useful starting points. Please do not send sensitive identity or payment documents through this general enquiry form.</p>
            </details>
        </div>
    </div>
</section>
@endsection
