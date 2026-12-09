@extends('layouts.public')
@section('title','Transport · '.($site['company_name']??'Sparkling Tours'))
@section('content')
<header class="transport-hero">
    <img class="transport-hero-photo" src="{{asset('images/serengeti-safari-vehicle.jpg')}}" alt="" aria-hidden="true">
    <div class="transport-hero-overlay" aria-hidden="true"></div>
    <div class="container transport-hero-content">
        <div class="eyebrow">Transport services</div>
        <h1>Getting you where you need to go.</h1>
    </div>
</header>

<section class="container transport-description">
    <div class="eyebrow">Travel with ease</div>
    <h2>Reliable transport for your journey across Tanzania.</h2>
    <p>We provide transport services connecting airports, towns, hotels, attractions and other destinations across Tanzania Mainland and Zanzibar. Whether you need a transfer after your flight, a ride between places during your stay, or transport to a destination on your itinerary, our team can help you plan the route.</p>
    <p>Choose from the available routes below and send us your travel details. When you book, include your pickup and drop-off locations, preferred date and time, number of passengers and luggage needs. This helps us review your request and identify a suitable transport option for your party.</p>
    <p>Our team will check the route and availability, then contact you to discuss the arrangements. If your exact route is not listed, <a href="{{route('contact')}}">contact us</a> and tell us where you would like to travel. We will be happy to discuss your transport needs.</p>
</section>

<section class="container section-pad transport-routes">
    <h2>Available routes</h2>
    @forelse($routes as $route)
        <div class="transport-route-row">
            <div>
                <h3>{{$route->name}}</h3>
                <p>{{$route->region->name}} · Approximately {{$route->duration_minutes}} min</p>
            </div>
            <a href="{{ $route->activeFares->isNotEmpty() ? route('transport.book',$route->slug) : route('contact',['route'=>$route->slug]) }}">Book transport <span aria-hidden="true">→</span></a>
        </div>
    @empty
        <p class="data-empty">No transport routes are currently available.</p>
    @endforelse
</section>
@endsection
<style>
.transport-hero{position:relative;display:flex;min-height:clamp(420px,42vw,570px);align-items:center;overflow:hidden;background:#183c34;color:#fff;isolation:isolate}
.transport-hero-photo,.transport-hero-overlay{position:absolute;inset:0;width:100%;height:100%}
.transport-hero-photo{z-index:-2;object-fit:cover;object-position:center 63%}
.transport-hero-overlay{z-index:-1;background:linear-gradient(90deg,#102f29e8 0%,#102f29a6 50%,#102f2940 100%)}
.transport-hero-content{padding-top:70px;padding-bottom:70px}
.transport-hero-content .eyebrow{color:#f4d6ab}
.transport-hero-content h1{max-width:850px;margin:0;color:#fff;font-size:clamp(2.8rem,5.4vw,5rem);line-height:1.04}
.transport-description{max-width:900px;padding-top:68px}
.transport-description h2{max-width:780px;margin-bottom:20px}
.transport-description p{font-size:16px;line-height:1.8}
.transport-description p:last-child{margin-bottom:0}
.transport-routes{padding-top:65px}
.transport-routes h2{margin-bottom:24px}
.transport-route-row{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:22px 0;border-bottom:1px solid var(--line)}
.transport-route-row h3{margin:0;font-size:clamp(1.15rem,2vw,1.45rem)}
.transport-route-row h3 span{color:var(--orange)}
.transport-route-row p{margin:5px 0 0;font-size:14px}
.transport-route-row>a{flex:0 0 auto;font-size:14px;font-weight:600;text-decoration:none}
@media(max-width:575px){.transport-route-row{align-items:flex-start;flex-direction:column;gap:8px}}
@media(max-width:767px){.transport-hero{min-height:440px}.transport-hero-photo{object-position:58% 63%}.transport-hero-overlay{background:linear-gradient(90deg,#102f29d9 0%,#102f2980 100%),linear-gradient(0deg,#102f29a8 0%,transparent 75%)}.transport-hero-content{padding-top:65px;padding-bottom:65px}.transport-hero-content h1{font-size:clamp(2.65rem,10vw,4rem)}.transport-description{padding-top:48px}}
</style>
