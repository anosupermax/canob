@extends('layouts.app')

@section('title', 'Terms & Conditions | Canobs Global Travel and Tours Limited')
@section('meta_description', 'Terms and Conditions for travel services provided by Canobs Global Travel and Tours Limited.')

@section('content')
<section id="top" style="background:linear-gradient(135deg,#071B33 0%,#0A2540 55%,#0B3D91 100%);padding:9rem 1rem 4.5rem;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-10rem;right:-8rem;width:28rem;height:28rem;border-radius:50%;background:rgba(201,168,76,0.12);"></div>
    <div style="max-width:56rem;margin:0 auto;position:relative;z-index:1;">
        <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(255,255,255,0.09);border:1px solid rgba(255,255,255,0.14);color:#E1C072;border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1.25rem;">Legal</div>
        <h1 style="font-size:clamp(2.2rem,5vw,3.4rem);font-weight:800;color:white;letter-spacing:-0.03em;line-height:1.1;margin-bottom:1rem;">Terms &amp; Conditions</h1>
        <p style="color:rgba(255,255,255,0.72);font-size:1rem;line-height:1.8;max-width:40rem;">The terms that govern the travel services provided by Canobs Global Travel and Tours Limited.</p>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:48rem;margin:0 auto;">
        <p style="color:#64748b;font-size:0.85rem;margin-bottom:2rem;"><strong>Last updated:</strong> {{ date('F Y') }}</p>

        <div style="color:#475569;font-size:0.95rem;line-height:1.85;">
            <p style="margin-bottom:1.5rem;">
                These Terms &amp; Conditions apply to the use of our website and the travel services provided by Canobs Global Travel and Tours Limited. By submitting an enquiry or engaging our services, you agree to these terms.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">1. Our Services</h2>
            <p style="margin-bottom:1.5rem;">
                We provide travel-related services including visa advisory services, international and domestic flight reservations, hotel reservations, airport transfers, tour packages and holiday planning, travel insurance guidance, and study abroad visa processing. Our services are advisory and coordination services; we do not act as an airline, hotel, embassy, or educational institution.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">2. Enquiries and Bookings</h2>
            <p style="margin-bottom:1.5rem;">
                An enquiry does not create a binding booking. Bookings are confirmed only after we have confirmed availability, received the required information and payment, and issued a written confirmation. All bookings remain subject to the terms and conditions of the relevant airlines, hotels, tour operators, embassies, and other suppliers.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">3. Client Responsibilities</h2>
            <p style="margin-bottom:1rem;">You are responsible for:</p>
            <ul style="list-style:disc;padding-left:1.4rem;margin-bottom:1.5rem;">
                <li style="margin-bottom:0.4rem;">Providing accurate, complete, and timely information and documents.</li>
                <li style="margin-bottom:0.4rem;">Ensuring that passports, visas, health documents, and other travel requirements are valid and in order.</li>
                <li style="margin-bottom:0.4rem;">Reviewing all booking details, names, dates, and itineraries before confirmation.</li>
                <li>Meeting any payment deadlines communicated to you.</li>
            </ul>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">4. Fees and Payments</h2>
            <p style="margin-bottom:1.5rem;">
                Our service fees are communicated before engagement and may vary depending on the services requested. Third-party costs such as airfare, accommodation, visa fees, insurance, and supplier charges are separate unless expressly stated otherwise. Payments are subject to the timelines and methods we provide.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">5. Changes, Cancellations, and Refunds</h2>
            <p style="margin-bottom:1.5rem;">
                Changes, cancellations, and refunds are subject to the policies of the relevant suppliers and any applicable service fees. Some tickets, reservations, and visa fees may be non-refundable. We will explain the applicable terms before you confirm a booking where possible.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">6. Visas, Immigration, and Admissions</h2>
            <p style="margin-bottom:1.5rem;">
                Visa, immigration, and admission decisions are made solely by the relevant embassies, immigration authorities, and institutions. We provide guidance and application support but do not guarantee approval, admission, or processing times. You are responsible for complying with all applicable laws and entry requirements.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">7. Travel Documents and Requirements</h2>
            <p style="margin-bottom:1.5rem;">
                You must hold a valid passport and any required visas, permits, vaccinations, or health documents for your journey. Requirements can change without notice. We are not responsible for denied boarding, entry refusal, or losses resulting from incomplete or invalid documentation.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">8. Limitation of Liability</h2>
            <p style="margin-bottom:1.5rem;">
                To the extent permitted by law, Canobs Global Travel and Tours Limited is not liable for indirect or consequential losses, or for acts, omissions, delays, or failures of airlines, hotels, embassies, immigration authorities, tour operators, or other third parties. Nothing in these terms excludes liability that cannot lawfully be excluded.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">9. Intellectual Property</h2>
            <p style="margin-bottom:1.5rem;">
                The content, branding, and materials on this website are owned by or licensed to Canobs Global Travel and Tours Limited and may not be reproduced or used without permission.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">10. Governing Law</h2>
            <p style="margin-bottom:1.5rem;">
                These terms are governed by the laws of the Federal Republic of Nigeria. Any disputes are subject to the jurisdiction of the competent courts in Nigeria.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">11. Changes to These Terms</h2>
            <p style="margin-bottom:1.5rem;">
                We may update these Terms &amp; Conditions from time to time. Changes will be posted on this page with an updated date.
            </p>

            <h2 style="font-size:1.25rem;font-weight:800;color:#0A1628;margin:2rem 0 0.75rem;">12. Contact</h2>
            <p style="margin-bottom:1.5rem;">
                For questions about these terms or our services, please contact us through the enquiry form on our website.
            </p>

            <a href="{{ route('contact') }}" class="btn-primary" style="margin-top:1rem;">Contact Our Team</a>
        </div>
    </div>
</section>
@endsection
