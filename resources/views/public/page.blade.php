@extends('layouts.public')
@section('title',$page->title)
@section('description',$page->meta_description??'Travel information and booking arrangements.')
@section('content')
<header class="page-intro @if($page->slug === 'about') about-page-hero @endif">
    <div class="container">
        <div class="eyebrow">{{$site['company_name']??'Sparkling Tours'}}</div>
        <h1>{{$page->title}}</h1>
    </div>
</header>

@if($page->slug === 'about')
    <section class="container section-pad about-page">
        <div class="about-story-heading">
            <span class="about-story-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m15.7 8.3-2.2 5.2-5.2 2.2 2.2-5.2 5.2-2.2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <circle cx="12" cy="12" r="1" fill="currentColor"/>
                </svg>
            </span>
            <h2>Who We Are.</h2>
        </div>
        <div class="about-story-layout">
            <div class="about-story-copy">
                <p>Sparkling Tours and Safaris is a Tanzania-based travel and tour company dedicated to helping travellers discover the beauty, culture and unforgettable experiences of Tanzania and Zanzibar. We are passionate about creating meaningful travel experiences that connect visitors with the country's remarkable destinations, rich traditions, wildlife and beautiful coastlines.</p>
                <p>We offer travel planning and tourism services, including safari experiences, Zanzibar excursions, cultural tours, beach holidays, accommodation guidance and customised travel arrangements. Whether you are looking for a relaxing island escape, an exciting wildlife adventure or an opportunity to explore local communities, we help you find experiences that match your interests, preferences and budget.</p>
                <p>Our goal is to make travelling easier, more enjoyable and more rewarding through personalised assistance, local destination knowledge, thoughtful planning and a commitment to customer care. From your first enquiry to the planning of your journey, we aim to provide helpful guidance and a welcoming experience at every step.</p>
                <p>At Sparkling Tours and Safaris, we believe that every journey should tell a story. Let us help you discover Tanzania, one unforgettable experience at a time.</p>
                <a class="btn btn-primary mt-2" href="{{ route('contact') }}">Discover Your Next Journey <span aria-hidden="true">→</span></a>
            </div>
            <div class="about-story-gallery" role="group" aria-label="Travel experiences in Tanzania and Zanzibar">
                <figure class="about-story-photo about-story-photo-first">
                    <img src="{{asset('images/0.jpg')}}" alt="Visitors exploring a natural spring in Zanzibar" loading="lazy">
                </figure>
                <figure class="about-story-photo about-story-photo-second">
                    <img src="{{asset('images/4.jpg')}}" alt="A local host welcoming visitors in Zanzibar" loading="lazy">
                </figure>
                <figure class="about-story-photo about-story-photo-third">
                    <img src="{{asset('images/6.jpg')}}" alt="Travelers enjoying an activity on the Zanzibar coast" loading="lazy">
                </figure>
            </div>
        </div>
    </section>

    <section class="about-purpose-section" aria-labelledby="about-purpose-title">
        <div class="container">
            <div class="about-purpose-shell">
                <h2 id="about-purpose-title">Our mission &amp; vision</h2>
                <div class="about-purpose-values" aria-label="Our experiences">
                    <div class="about-purpose-value">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 16.5 21 7l-6.7 14-2.6-6.4L3 16.5Zm8.7-1.9L21 7M5 5.5h5m-2.5-2.5v5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Safari experiences</span>
                    </div>
                    <div class="about-purpose-value">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.6 7-12a7 7 0 1 0-14 0c0 5.4 7 12 7 12Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="9" r="2.2" stroke="currentColor" stroke-width="1.5"/></svg>
                        <span>Zanzibar excursions</span>
                    </div>
                    <div class="about-purpose-value">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.5"/><circle cx="17" cy="9" r="2.4" stroke="currentColor" stroke-width="1.5"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13a5.5 5.5 0 0 1 5.5 5.5V20m.3-6.5a4.5 4.5 0 0 1 5.7 4.3V20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <span>Cultural tours</span>
                    </div>
                    <div class="about-purpose-value">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/><path d="M12 2v3m0 14v3M4.93 4.93l2.12 2.12m9.9 9.9 2.12 2.12M2 12h3m14 0h3M4.93 19.07l2.12-2.12m9.9-9.9 2.12-2.12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <span>Beach holidays</span>
                    </div>
                </div>
                <div class="about-purpose-panel">
                    <article class="about-purpose-item">
                        <span class="about-purpose-item-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg>
                        </span>
                        <div>
                            <div class="eyebrow">Our vision</div>
                            <h3>Help every guest feel welcome.</h3>
                            <p>Our vision is for visitors to experience Tanzania with curiosity, respect and a sense of connection—to its places, people, cultures and natural landscapes—and to take home memories they are glad to share.</p>
                        </div>
                    </article>
                    <article class="about-purpose-item">
                        <span class="about-purpose-item-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 20V5.5A1.5 1.5 0 0 1 5.5 4H20v12h-9l-7 4Zm0-4h3m3-8v4m-2-2h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div>
                            <div class="eyebrow">Our mission</div>
                            <h3>Make planning feel clear and personal.</h3>
                            <p>Our mission is to help travelers explore Tanzania through useful local guidance, clear communication and travel arrangements shaped around each guest’s interests. We review every request with care and confirm services, availability and costs before arrangements are finalized.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="container section-pad about-page about-services-section">
        <div class="about-page-services">
            <div class="eyebrow">How we can help</div>
            <h2>Travel services</h2>
            <p class="about-services-intro">Explore the services available through our website and send us a request. Our team can discuss the details and check availability with relevant providers.</p>
            @php
                $helpServices = [
                    ['title' => 'Tour planning', 'description' => 'Browse published tours or tell us what you would like to include in a trip.', 'image' => 'serengeti-lion.jpg', 'alt' => 'A lion in Tanzania’s Serengeti'],
                    ['title' => 'Private transport', 'description' => 'Request a vehicle for an available route, with trip details reviewed by our team.', 'image' => 'serengeti-safari-vehicle.jpg', 'alt' => 'Safari vehicle exploring Tanzania’s Serengeti'],
                    ['title' => 'Guides and activities', 'description' => 'Explore listed guide services and experiences, subject to availability and agreed arrangements.', 'image' => 'jozaniforest.jpg', 'alt' => 'A forest trail in Zanzibar'],
                    ['title' => 'Places and culture', 'description' => 'Discover destinations, local food experiences and travel information across the site.', 'image' => '14.jpg', 'alt' => 'Local crafts and souvenirs in Zanzibar'],
                    ['title' => 'Accommodation requests', 'description' => 'For eligible tour requests, share your stay preferences so our team can discuss suitable options.', 'image' => '10.jpg', 'alt' => 'A hotel courtyard in Zanzibar'],
                    ['title' => 'Helpful guidance', 'description' => 'Ask questions about your request and the next steps before confirming arrangements.', 'image' => '3.jpg', 'alt' => 'A welcoming place to stay in Zanzibar'],
                ];
            @endphp
            <div class="about-service-grid">
                @foreach($helpServices as $service)
                    <article class="about-service-item">
                        <img src="{{asset('images/'.$service['image'])}}" alt="{{$service['alt']}}" loading="lazy">
                        <div class="about-service-copy">
                            <h3>{{$service['title']}}</h3>
                            <p>{{$service['description']}}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
        <div class="about-page-welcome text-center">
            <h2>Let’s start planning your Tanzania experience.</h2>
            <p class="mx-auto mt-3">We look forward to welcoming you. Get in touch with Sparkling Tours and Safaris, share what you have in mind, and let our team guide you through the options.</p>
            <a class="btn btn-primary mt-2" href="{{route('contact')}}">Contact us →</a>
        </div>
    </section>
@else
    <section class="container section-pad">
        <div class="row">
            <div class="col-lg-8">
                <div class="detail-copy">{{$page->body}}</div>
                <a class="btn btn-outline-primary mt-4" href="{{route('contact')}}">Talk to our team →</a>
            </div>
        </div>
    </section>
@endif
@endsection
<style>
.page-intro.about-page-hero{display:flex;min-height:clamp(340px,43vw,550px);align-items:end;overflow:hidden;padding:0 0 clamp(42px,6vw,72px);border:0;background:linear-gradient(90deg,#102f29dc 0%,#102f2975 58%,#102f2920 100%),url('/images/7.jpg') center 55%/cover no-repeat;color:#fff}
.about-page-hero .eyebrow{color:#f4d6ab}
.about-page-hero h1{max-width:850px;margin:0;color:#fff;font-size:clamp(2.5rem,5.2vw,4.7rem);line-height:1.03}
.about-story-heading{display:grid;justify-items:center;gap:10px;margin:0 auto 32px;text-align:center}
.about-story-icon{display:grid;width:44px;height:44px;place-items:center;border:1px solid #dce3db;border-radius:50%;background:#fffdf8;color:var(--forest)}
.about-story-icon svg{width:23px;height:23px}
.about-story-heading h2{position:relative;margin:0;padding-bottom:13px;font-size:clamp(2rem,3.2vw,2.8rem)}
.about-story-heading h2::after{position:absolute;bottom:0;left:50%;width:68px;height:2px;background:#8b9b80;content:'';transform:translateX(-50%)}
.about-story-layout{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,.92fr);align-items:stretch;gap:clamp(28px,5vw,62px)}
.about-story-copy{align-self:center}
.about-story-copy p{margin:0 0 13px;color:var(--muted);font-size:14px;line-height:1.68}
.about-story-copy p:last-of-type{margin-bottom:0}
.about-story-gallery{display:grid;min-width:0;grid-template-columns:repeat(3,minmax(0,1fr));align-items:center;gap:12px}
.about-story-photo{height:clamp(300px,31vw,390px);margin:0;overflow:hidden;border-radius:22px 22px 14px 14px;background:#e8eee8;box-shadow:0 18px 40px #153d341a}
.about-story-photo-first,.about-story-photo-third{height:clamp(260px,27vw,350px)}
.about-story-photo-second{height:clamp(340px,36vw,440px)}
.about-story-photo img{display:block;width:100%;height:100%;object-fit:cover}
.about-story-photo-first img{object-position:center 56%}
.about-story-photo-second img{object-position:center 38%}
.about-story-photo-third img{object-position:center 48%}
.about-purpose-section{position:relative;overflow:hidden;padding:clamp(58px,7vw,84px) 0;background-color:#f6efdf;background-image:radial-gradient(circle at 16px 16px,transparent 10px,#e9dfca 10.5px,transparent 12px),radial-gradient(circle at 54px 48px,transparent 7px,#eee5d3 7.5px,transparent 9px);background-size:88px 78px}
.about-purpose-shell{max-width:980px;margin:0 auto}
.about-purpose-shell>h2{margin:0 0 22px;text-align:center;font-size:clamp(2rem,3.3vw,2.8rem)}
.about-purpose-values{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));align-items:center;gap:12px;padding:22px 26px;border-radius:20px;background:#668f30;color:#fff;box-shadow:0 18px 35px #173a2e20}
.about-purpose-value{display:grid;justify-items:center;gap:9px;text-align:center;color:#fff;font-size:12px;font-weight:600;line-height:1.35}
.about-purpose-value svg{width:26px;height:26px}
.about-purpose-panel{position:relative;z-index:1;display:grid;max-width:900px;grid-template-columns:repeat(2,minmax(0,1fr));gap:0;margin:-20px auto 0;padding:52px 32px 32px;border-radius:22px;background:#fff;box-shadow:0 20px 50px #173a2e16}
.about-purpose-item{display:grid;grid-template-columns:34px minmax(0,1fr);align-items:start;gap:14px;padding:4px 26px 8px}
.about-purpose-item:first-child{border-right:1px solid #dfe5dc}
.about-purpose-item-icon{display:grid;width:30px;height:30px;place-items:center;color:var(--forest)}
.about-purpose-item-icon svg{width:24px;height:24px}
.about-purpose-item .eyebrow{margin-bottom:10px}
.about-purpose-item h3{margin:0 0 12px;font-size:clamp(1.2rem,2vw,1.6rem)}
.about-purpose-item p{margin:0;color:var(--muted);font-size:13px;line-height:1.7}
.about-page-services>p,.about-page-welcome p{max-width:760px;color:var(--muted)}
.about-services-intro{margin-bottom:0}
.about-service-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:34px 22px;margin-top:30px}
.about-service-item{min-width:0}
.about-service-item img{display:block;width:100%;height:clamp(210px,23vw,280px);object-fit:cover;border-radius:18px;background:#e8eee8}
.about-service-copy{padding:17px 4px 0}
.about-service-copy h3{margin:0 0 8px;font-size:1.3rem}
.about-service-copy p{margin:0;color:var(--muted);font-size:13px;line-height:1.7}
.about-page-welcome{margin-top:58px;padding:clamp(28px,5vw,55px);background:#eaeedf;border-radius:18px}
.about-page-welcome p{max-width:680px}
@media(max-width:991px){
    .about-story-layout{grid-template-columns:1fr}
    .about-story-gallery{width:min(100%,650px);margin:0 auto}
    .about-story-photo{height:clamp(280px,40vw,360px)}
    .about-story-photo-first,.about-story-photo-third{height:clamp(230px,34vw,310px)}
    .about-story-photo-second{height:clamp(300px,45vw,390px)}
    .about-service-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:767px){
    .page-intro.about-page-hero{min-height:360px;background-position:55% 28%}
    .about-page-hero h1{font-size:clamp(2.4rem,9vw,3.8rem)}
    .about-page.section-pad{padding-top:58px}
    .about-purpose-panel{grid-template-columns:1fr;gap:26px;padding:46px 26px 28px}
    .about-purpose-item{padding:0}
    .about-purpose-item:first-child{padding-bottom:24px;border-right:0;border-bottom:1px solid #dfe5dc}
}
@media(max-width:575px){
    .about-story-heading{margin-bottom:25px}
    .about-story-layout{gap:26px}
    .about-story-gallery{gap:10px}
    .about-story-photo{height:240px;border-radius:18px 18px 12px 12px}
    .about-story-photo-first,.about-story-photo-third{height:200px}
    .about-story-photo-second{height:270px}
    .about-story-copy p{font-size:13px}
    .about-purpose-section{padding:50px 0}
    .about-purpose-values{grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 10px;padding:20px 14px}
    .about-purpose-value{font-size:11px}
    .about-purpose-panel{padding:42px 20px 24px}
    .about-service-grid{gap:25px 14px;margin-top:24px}
    .about-service-item img{height:190px;border-radius:14px}
    .about-service-copy{padding:13px 2px 0}
    .about-service-copy h3{font-size:1.1rem}
    .about-service-copy p{font-size:12px}
    .about-page-welcome{margin-top:40px}
}
</style>
