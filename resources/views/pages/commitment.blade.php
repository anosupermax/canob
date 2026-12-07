@extends('layouts.app')

@section('title', 'Our Commitment | Canobs Global Travel and Tours Limited')
@section('meta_description', 'See the values that guide Canobs Global Travel and Tours Limited, including excellence, trust, and dependable support for every journey.')

@section('content')
<section id="top" class="page-hero page-hero--commitment" style="--page-hero-image:url('{{ asset('images/canobs/beach.jpg') }}');">
    <div class="page-hero__inner">
        <div class="page-hero__eyebrow">Our promise</div>
        <h1 class="page-hero__title">Excellence in every journey</h1>
        <p class="page-hero__copy">We are committed to delivering dependable travel support, lasting client relationships, and practical solutions that help people and businesses move forward with confidence.</p>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="display:grid;gap:1.5rem;" class="md:grid-cols-3">
            @php
                $pillars = [
                    ['title' => 'Excellence', 'text' => 'Quality in every detail, from first enquiry to final booking.', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.98 10.1c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                    ['title' => 'Trust', 'text' => 'We build lasting relationships through honesty, clarity, and support.', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                    ['title' => 'Global Opportunities', 'text' => 'We connect people and businesses across borders with real possibilities.', 'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ];
            @endphp
            @foreach($pillars as $pillar)
                <div class="reveal" style="background:white;border:1px solid rgba(7,27,51,0.06);border-radius:1.25rem;padding:1.75rem;box-shadow:0 15px 35px rgba(7,27,51,0.04);">
                    <div style="width:2.8rem;height:2.8rem;border-radius:0.8rem;background:rgba(201,168,76,0.12);display:flex;align-items:center;justify-content:center;color:#A88A3E;margin-bottom:1rem;">
                        <svg style="width:1.2rem;height:1.2rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $pillar['icon'] }}"/></svg>
                    </div>
                    <h3 style="font-size:1.05rem;font-weight:800;color:#0A1628;margin-bottom:0.55rem;">{{ $pillar['title'] }}</h3>
                    <p style="color:#64748b;line-height:1.7;margin:0;">{{ $pillar['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding" style="background:#f8fafc;">
    <div style="max-width:80rem;margin:0 auto;padding:0 1rem;">
        <div style="max-width:46rem;margin-bottom:2.25rem;">
            <div style="display:inline-flex;align-items:center;background:rgba(201,168,76,0.12);color:#876C31;border-radius:9999px;padding:0.38rem 0.9rem;font-size:0.76rem;font-weight:700;margin-bottom:1rem;">How we put it into practice</div>
            <h2 class="section-title" style="margin-bottom:0.8rem;">A good travel experience starts with clear expectations.</h2>
            <p style="color:#64748b;line-height:1.8;margin:0;">Our values guide how we listen, explain options, and coordinate the details around your plans.</p>
        </div>

        <div style="display:grid;gap:1rem;" class="md:grid-cols-3">
            @foreach([
                ['title' => 'Straightforward guidance', 'text' => 'We explain the service being discussed, the information needed, and the supplier or application conditions to review before you decide.'],
                ['title' => 'Careful coordination', 'text' => 'We pay attention to names, dates, preferences, and the details that connect flights, stays, tours, and other arrangements.'],
                ['title' => 'Respectful communication', 'text' => 'We treat each enquiry as an individual conversation and aim to keep recommendations practical, clear, and relevant to your goals.'],
            ] as $standard)
                <article style="background:white;border-top:3px solid #0B3D91;padding:1.25rem 1.3rem;box-shadow:0 8px 24px rgba(7,27,51,0.04);">
                    <h3 style="font-size:1rem;font-weight:800;color:#0A1628;margin:0 0 0.55rem;">{{ $standard['title'] }}</h3>
                    <p style="font-size:0.84rem;color:#64748b;line-height:1.75;margin:0;">{{ $standard['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding" style="background:#f8fafc;">
    <div style="max-width:68rem;margin:0 auto;padding:0 1rem;">
        <div style="background:linear-gradient(110deg,rgba(7,27,51,0.97) 0%,rgba(7,27,51,0.88) 55%,rgba(7,27,51,0.76) 100%),url('{{ asset('images/canobs/beach.jpg') }}') center/cover no-repeat;border-radius:1.5rem;padding:2.5rem;color:white;">
            <div class="reveal" style="max-width:42rem;">
                <div style="display:inline-flex;align-items:center;gap:0.5rem;background:rgba(255,255,255,0.09);color:#E1C072;border:1px solid rgba(255,255,255,0.14);border-radius:9999px;padding:0.38rem 1rem;font-size:0.78rem;font-weight:700;margin-bottom:1rem;">Our commitment</div>
                <h2 style="font-size:clamp(1.9rem,4vw,2.8rem);font-weight:800;letter-spacing:-0.03em;margin-bottom:1rem;">We work to make travel less stressful and more rewarding.</h2>
                <p style="color:rgba(255,255,255,0.78);line-height:1.8;">We are committed to delivering excellence in every journey, building lasting relationships, and creating opportunities that open doors for individuals, businesses, and families across borders.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div style="max-width:56rem;margin:0 auto;padding:0 1rem;text-align:center;">
        <h2 class="section-title" style="margin-bottom:1rem;">Ready to plan with us?</h2>
        <p style="color:#475569;line-height:1.85;margin-bottom:2rem;">No matter the destination, our team is ready to help you map out the right travel plan.</p>
        <a href="{{ route('contact') }}" class="btn-primary">Start your enquiry</a>
    </div>
</section>
@endsection
