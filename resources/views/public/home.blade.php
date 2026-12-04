@extends('layouts.public')
@section('content')
<section class="hero" data-hero-slideshow>
    <div class="hero-slides" aria-hidden="true">
        <img class="hero-image is-active" data-hero-slide src="{{asset('images/zenj.jpg')}}" alt="" fetchpriority="high">
        <img class="hero-image" data-hero-slide src="{{asset('images/jozaniforest.jpg')}}" alt="" loading="lazy">
        <img class="hero-image" data-hero-slide src="{{asset('images/8.jpg')}}" alt="" loading="lazy">
        <img class="hero-image" data-hero-slide src="{{asset('images/serengeti-lion.jpg')}}" alt="" loading="lazy">
        <img class="hero-image" data-hero-slide src="{{asset('images/kilimanjaro-moshi.jpg')}}" alt="" loading="lazy">
    </div>
    <div class="hero-frame">
        <div class="hero-content">
            <div class="hero-copy">
                <div>
                    <div class="eyebrow hero-eyebrow">Journeys shaped around you</div>
                    <h1>{{$site['hero_heading']??'Find your kind of Zanzibar.'}}</h1>
                </div>
                <div class="hero-footnote">Zanzibar <span aria-hidden="true">·</span> Island escapes <span aria-hidden="true">·</span> Your own pace</div>
            </div>
            <div class="hero-aside">
                <div>
                    <div class="eyebrow hero-eyebrow">A little more than a getaway</div>
                    <p>{{$site['hero_text']??'From quiet island shores to the wild heart of the mainland, make room for a journey that feels like yours.'}}</p>
                    <div class="hero-actions">
                        <a class="btn btn-sand" href="{{route('tour.book')}}">{{$site['hero_button_primary']??__('ui.plan')}} <span aria-hidden="true">↗</span></a>
                        <a class="btn btn-outline-light" href="{{route('tours.index')}}">{{$site['hero_button_secondary']??__('ui.browse_tours')}}</a>
                    </div>
                </div>
                <a class="hero-scroll" href="#why-travel-with-us">
                    <span>Discover what makes it special</span>
                    <span class="hero-scroll-icon" aria-hidden="true">↓</span>
                </a>
            </div>
        </div>
    </div>
</section>
<section class="section-pad discover-section" aria-labelledby="discover-heading">
    <div class="container">
        <div class="discover-layout">
            <div class="discover-gallery" role="group" aria-label="Tanzania and Zanzibar travel experiences">
                <figure class="discover-photo discover-photo-main">
                    <img src="{{asset('images/13.jpg')}}" alt="Palm-lined coastal street in Zanzibar" loading="lazy">
                </figure>
                <figure class="discover-photo discover-photo-detail">
                    <img src="{{asset('images/Zanzibar.jpg')}}" alt="Oceanfront resort in Zanzibar" loading="lazy">
                </figure>
            </div>
            <div class="discover-copy">
                <div class="eyebrow">{{$site['company_name']??'Sparkling Tours and Safaris'}}</div>
                <h2 id="discover-heading"><span>Discover the World</span><span>with Us</span></h2>
                <p>Sparkling Tours and Safaris is a Tanzania-based travel and tour company dedicated to helping travellers discover the beauty, culture and unforgettable experiences of Tanzania and Zanzibar. We are passionate about creating meaningful travel experiences that connect visitors with the country's remarkable destinations, rich traditions, wildlife and beautiful coastlines.</p>
                <a href="{{route('pages.show','about')}}" class="btn btn-primary discover-cta">About Us <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="discover-benefits" role="list" aria-label="How we help you travel">
            <div class="discover-benefit" role="listitem">
                <span class="discover-benefit-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m3 11 18-7-7 18-3-8-8-3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m11 14 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </span>
                <h3>Local destination knowledge</h3>
                <p>Remarkable destinations, rich traditions, wildlife and beautiful coastlines.</p>
            </div>
            <div class="discover-benefit" role="listitem">
                <span class="discover-benefit-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 8.5 12 4l8 4.5v9L12 22l-8-4.5v-9Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m8.5 13 2.2 2.2 4.8-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3>Travel planning</h3>
                <p>Experiences that match your interests, preferences and budget.</p>
            </div>
            <div class="discover-benefit" role="listitem">
                <span class="discover-benefit-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="m15.8 8.2-2.2 5.4-5.4 2.2 2.2-5.4 5.4-2.2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                </span>
                <h3>Personalised assistance</h3>
                <p>From your first enquiry to the planning of your journey.</p>
            </div>
            <div class="discover-benefit" role="listitem">
                <span class="discover-benefit-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg>
                </span>
                <h3>Customer care</h3>
                <p>A welcoming experience at every step.</p>
            </div>
        </div>
    </div>
</section>
<section class="section-pad why-section" id="why-travel-with-us">
    @php
        $whyFeatures = [
            ['number' => '01', 'title' => 'Make it personal', 'description' => 'Choose the places and experiences that matter to you. We help connect the details.', 'image' => '2.jpg', 'alt' => 'A relaxing resort stay in Zanzibar'],
            ['number' => '02', 'title' => 'Know what comes next', 'description' => 'Review your request, receive a clear invoice and confirm your arrangements with our team.', 'image' => '11.jpg', 'alt' => 'A wooden walkway through Tanzania’s coastal forest'],
            ['number' => '03', 'title' => 'Travel at your pace', 'description' => 'Enjoy a tour or simply arrange the transfer you need. The choice is yours.', 'image' => 'serengeti-lion.jpg', 'alt' => 'Wildlife in the Serengeti'],
        ];
    @endphp
    <div class="container">
        <div class="why-showcase" data-why-showcase>
            <div class="why-image-tabs" role="tablist" aria-label="Why travel with us">
                @foreach($whyFeatures as $feature)
                    <button class="why-image-tab" id="why-tab-{{ $loop->index }}" type="button" role="tab"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        aria-controls="why-panel-{{ $loop->index }}"
                        aria-label="{{ $feature['number'] }} {{ $feature['title'] }}"
                        tabindex="{{ $loop->first ? '0' : '-1' }}">
                        <img src="{{ asset('images/'.$feature['image']) }}" alt="" loading="lazy">
                        <span class="why-image-shade"></span>
                        <span class="why-image-icon" aria-hidden="true">
                            @if($loop->first)
                                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.5"/><path d="m14.8 9.2-1.7 4-4 1.6 1.7-4 4-1.6Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                            @elseif($loop->last)
                                <svg viewBox="0 0 24 24" fill="none"><path d="M3 16.5 21 7l-6.7 14-2.6-6.4L3 16.5Zm8.7-1.9L21 7M5 5.5h5m-2.5-2.5v5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="6" width="16" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M9 6V4.5A1.5 1.5 0 0 1 10.5 3h3A1.5 1.5 0 0 1 15 4.5V6m-11 5h16m-11 0v2m6-2v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @endif
                        </span>
                    </button>
                @endforeach
            </div>
            <div class="why-copy">
                <div class="eyebrow">Why travel with us</div>
                <h2>Your trip.<br>Thoughtfully arranged.</h2>
                <p class="why-intro">{{ $site['why_text'] ?? '' }}</p>
                <div class="why-feature-panels">
                    @foreach($whyFeatures as $feature)
                        <div class="why-feature-panel" id="why-panel-{{ $loop->index }}" role="tabpanel"
                            aria-labelledby="why-tab-{{ $loop->index }}" @if(!$loop->first) hidden @endif>
                            <span class="why-feature-number">{{ $feature['number'] }}</span>
                            <div>
                                <h3>{{ $feature['title'] }}</h3>
                                <p>{{ $feature['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
        <section class="section-pad places-section" aria-labelledby="places-heading">
            <img class="places-backdrop" src="{{ asset('images/0.jpg') }}" alt="" aria-hidden="true" loading="lazy">
            <div class="places-inner">
                <div class="places-heading">
                    <div class="eyebrow">Island &amp; mainland journeys</div>
                    <h2 id="places-heading">Places you may like</h2>
                    <p>From Zanzibar’s island shores to Tanzania’s wild landscapes, find a place that feels like yours.</p>
                    <nav class="places-actions" aria-label="Browse destinations by region">
                        @foreach($destinationRegions as $region)
                            <a class="places-action" href="{{ route('catalog.index', [$region->slug, 'destinations']) }}">{{ $region->slug === 'zanzibar' ? 'Island escapes' : 'Wildlife & landscapes' }}</a>
                        @endforeach
                    </nav>
                </div>
                @php
                    $placesPhotos = [
                        ['file' => 'prisonIsland.jpg', 'alt' => 'Quiet beach and turquoise water in Zanzibar', 'region' => 'zanzibar'],
                        ['file' => '13.jpg', 'alt' => 'Traditional dhow sailing off the Zanzibar coast', 'region' => 'zanzibar'],
                        ['file' => 'stone-town.jpg', 'alt' => 'Historic Stone Town waterfront in Zanzibar', 'region' => 'zanzibar'],
                        ['file' => 'TheRock.jpg', 'alt' => 'The Rock restaurant on the Zanzibar coast', 'region' => 'zanzibar'],
                        ['file' => 'MnembaIsland.jpg', 'alt' => 'Mnemba Island surrounded by the Indian Ocean', 'region' => 'zanzibar'],
                        ['file' => 'jozaniforest.jpg', 'alt' => 'Wooden trail through Jozani forest', 'region' => 'zanzibar'],
                        ['file' => 'Kendwa.jpg', 'alt' => 'Kendwa beach in Zanzibar', 'region' => 'zanzibar'],
                        ['file' => 'nungwibeach.jpg', 'alt' => 'Nungwi beach on Zanzibar', 'region' => 'zanzibar'],
                        ['file' => 'kilimanjaro-moshi.jpg', 'alt' => 'Mount Kilimanjaro above Moshi', 'region' => 'mainland'],
                        ['file' => 'serengeti-lion.jpg', 'alt' => 'Lion in the Serengeti', 'region' => 'mainland'],
                    ];
                @endphp
                <div class="places-bubbles" role="group" aria-label="Featured places in Zanzibar and Tanzania">
                    @foreach($placesPhotos as $photo)
                        <a class="places-bubble places-bubble-{{ $loop->iteration }}" href="{{ route('catalog.index', [$photo['region'], 'destinations']) }}">
                            <img src="{{ asset('images/'.$photo['file']) }}" alt="{{ $photo['alt'] }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @if(($site['demo_mode']??'1')==='1')
        <section class="section-pad testimonials-section" aria-labelledby="testimonials-heading">
            @php
                $stories = [
                    [
                        'quote' => 'From the very first inquiry to the final day of our trip, everything was thoughtfully arranged. The team made us feel welcome, cared for and completely at ease.',
                        'name' => 'Amina Hassan',
                        'trip' => 'Zanzibar Holiday',
                        'location' => 'Zanzibar'
                    ],
                    [
                        'quote' => 'Our safari experience was beyond expectations. The guides were knowledgeable, friendly and passionate about Tanzania. Every moment felt special.',
                        'name' => 'James Anderson',
                        'trip' => 'Wildlife Safari',
                        'location' => 'Mainland Tanzania'
                    ],
                    [
                        'quote' => 'What impressed us most was the personal attention. The team listened to what we wanted, helped us plan the perfect getaway and made our journey truly memorable.',
                        'name' => 'Sarah Williams',
                        'trip' => 'Custom Travel Experience',
                        'location' => 'Tanzania'
                    ],
                ];
            @endphp
            <div class="container">
                <div class="row align-items-stretch g-4 g-lg-5 testimonials-layout">
                    <div class="col-lg-4">
                        <div class="testimonials-intro">
                            <div>
                                <div class="eyebrow">Experiences that speak for themselves</div>
                                <h2 id="testimonials-heading"><span>Every journey leaves</span><span>a beautiful story.</span></h2>
                                <p class="mt-3 mb-0">
                                    Discover what makes travelling with Sparkling Tours and Safaris special —
                                    thoughtful planning, warm hospitality, local expertise and unforgettable
                                    moments across Tanzania and Zanzibar.
                                </p>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="testimonial-carousel" data-testimonial-carousel>
                            <div class="testimonial-deck" aria-live="polite">
                                @foreach ($stories as $story)
                                    <figure class="testimonial-card testimonial-card-{{ $loop->iteration }}" data-testimonial-slide>
                                    <div class="testimonial-stars" aria-label="Five-star illustrative rating">
                                        ★★★★★
                                    </div>
                                    <blockquote>
                                        “{{ $story['quote'] }}”
                                    </blockquote>
                                    <figcaption>
                                        <span class="testimonial-mark" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none">
                                                <path d="M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7m-12 2h16v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9Zm0 3h16m-11 0v2m6-2v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span>
                                            <strong>{{ $story['name'] }}</strong>
                                            <small>{{ $story['trip'] }} · {{ $story['location'] }}</small>
                                        </span>
                                    </figcaption>
                                    </figure>
                                @endforeach
                            </div>
                            <div class="testimonial-controls" hidden>
                                <button class="testimonial-arrow" type="button" data-testimonial-prev aria-label="Previous testimonial">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <div class="testimonial-dots" aria-label="Choose a testimonial">
                                    @foreach ($stories as $story)
                                        <button class="testimonial-dot" type="button" data-testimonial-dot aria-label="Show testimonial {{ $loop->iteration }}"></button>
                                    @endforeach
                                </div>
                                <button class="testimonial-arrow" type="button" data-testimonial-next aria-label="Next testimonial">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
@endsection
<style>
.eyebrow {
    font-family: 'Palatino Linotype', 'Book Antiqua', Georgia, 'Times New Roman', serif;
    font-weight: 600;
    letter-spacing: 0.08em;
}
</style>