@extends('layouts.public')
@section('title','Transport · '.($site['company_name']??'Sparkling Tours'))
@section('content')
<header class="transport-hero">
    <img class="transport-hero-photo" src="{{asset('images/serengeti-safari-vehicle.jpg')}}" alt="" aria-hidden="true">
    <div class="transport-hero-overlay" aria-hidden="true"></div>
    <div class="container transport-hero-content">
        <div class="transport-hero-copy">
            <div class="eyebrow">Your next connection</div>
            <h1>A simpler way<br>to get there.</h1>
            <p>Choose your route and a transport type that suits your party. Our team will check availability and send your payment details.</p>
        </div>
        <form class="transport-search" method="get">
            <div class="transport-search-field">
                <label for="region-filter">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.6 7-12a7 7 0 1 0-14 0c0 5.4 7 12 7 12Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="9" r="2.2" stroke="currentColor" stroke-width="1.5"/></svg>
                    <span>Region</span>
                </label>
                <select class="form-select" name="region" id="region-filter">
                    <option value="">Both regions</option>
                    @foreach($regions as $region)
                        <option value="{{$region->id}}" @selected(request('region')==$region->id)>{{$region->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="transport-search-field">
                <label for="route-filter">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="6" cy="18" r="2.5" stroke="currentColor" stroke-width="1.5"/><circle cx="18" cy="6" r="2.5" stroke="currentColor" stroke-width="1.5"/><path d="M8.5 18H11a4 4 0 0 0 4-4V10a4 4 0 0 1 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    <span>Origin or destination</span>
                </label>
                <input class="form-control" name="q" id="route-filter" value="{{request('q')}}" placeholder="For example, Stone Town">
            </div>
            <button type="submit" class="btn transport-search-button">Find routes <span aria-hidden="true">→</span></button>
        </form>
    </div>
</header>

<section class="container section-pad transport-results">
    <div class="transport-route-grid">
        @forelse($routes as $route)
            @php($photo=$route->media??$route->activeFares->first()?->vehicleType?->media)
            <article class="transport-route-card">
                <img
                    class="transport-route-photo"
                    src="{{$photo?->url()??asset(!empty($site['fallback_path'])?$site['fallback_path']:'images/zanzibar-beach.jpg')}}"
                    alt="{{$photo?->alt??$site['fallback_alt']??$route->name}}"
                    loading="lazy"
                >
                <div class="transport-route-copy">
                    <div class="transport-route-meta">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.6 7-12a7 7 0 1 0-14 0c0 5.4 7 12 7 12Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="9" r="2.2" stroke="currentColor" stroke-width="1.5"/></svg>
                            {{$route->region->name}}
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            Approximately {{$route->duration_minutes}} min
                        </span>
                    </div>
                    <h2>{{$route->origin}} <span aria-hidden="true">→</span><br>{{$route->destination}}</h2>
                    <p class="transport-route-description">{{$route->description}}</p>
                    <div class="transport-route-fares">
                        <div class="transport-route-types">
                            @foreach($route->activeFares as $fare)
                                <span class="pill">{{$fare->vehicleType->name}}</span>
                            @endforeach
                        </div>
                        @foreach($route->activeFares as $fare)
                            <div class="transport-route-fare">
                                <span>{{$fare->vehicleType->name}}</span>
                                <strong>{{\App\Support\Money::format($fare->price,$fare->currency)}}</strong>
                                <span>{{str_replace('_',' ',$fare->pricing_basis)}}</span>
                            </div>
                        @endforeach
                    </div>
                    <a class="btn btn-primary transport-route-book" href="{{route('transport.book',$route->slug)}}">Book transport <span aria-hidden="true">→</span></a>
                </div>
            </article>
        @empty
            <div class="data-empty">No routes match your search. <a href="{{route('contact')}}">Ask our team for help.</a></div>
        @endforelse
    </div>
    <div class="transport-pagination">{{$routes->links()}}</div>
</section>
@endsection
<style>
.transport-hero{position:relative;display:flex;min-height:clamp(500px,45vw,620px);align-items:stretch;overflow:hidden;background:#183c34;color:#fff;isolation:isolate}
.transport-hero-photo,.transport-hero-overlay{position:absolute;inset:0;width:100%;height:100%}
.transport-hero-photo{z-index:-2;object-fit:cover;object-position:center 63%}
.transport-hero-overlay{z-index:-1;background:linear-gradient(90deg,#102f29e8 0%,#102f29a6 43%,#102f2940 100%),linear-gradient(0deg,#102f29b8 0%,transparent 55%)}
.transport-hero-content{display:flex;flex-direction:column;justify-content:space-between;gap:46px;padding-top:clamp(74px,10vw,128px);padding-bottom:42px}
.transport-hero-copy{max-width:620px}
.transport-hero-copy .eyebrow{color:#f4d6ab}
.transport-hero-copy h1{margin:0;color:#fff;font-size:clamp(2.8rem,5.4vw,5rem);line-height:1.02}
.transport-hero-copy p{max-width:520px;margin:20px 0 0;color:#f4f1e7;font-size:15px;line-height:1.75}
.transport-search{display:grid;grid-template-columns:minmax(180px,.85fr) minmax(280px,1.55fr) auto;align-items:end;gap:10px;padding:12px;border-radius:12px;background:#f2c532;box-shadow:0 18px 48px #102f2940}
.transport-search-field{min-width:0;padding:8px 13px 7px;border-radius:8px;background:#fff}
.transport-search-field label{display:flex;align-items:center;gap:7px;margin:0;color:#66736c;font-size:11px;font-weight:700}
.transport-search-field label svg{width:15px;height:15px;color:var(--forest)}
.transport-search-field .form-select,.transport-search-field .form-control{min-height:34px;padding:4px 0 0;border:0;border-radius:0;background-color:transparent;box-shadow:none;color:var(--ink);font-size:13px}
.transport-search-field .form-control::placeholder{color:#8b9690;opacity:1}
.transport-search-button{display:inline-flex;min-width:145px;min-height:52px;align-items:center;justify-content:center;gap:12px;border:0;background:var(--forest);color:#fff}
.transport-search-button:hover,.transport-search-button:focus{background:#235848;color:#fff}
.transport-results{padding-top:clamp(56px,7vw,86px)}
.transport-route-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));align-items:stretch;gap:38px 24px}
.transport-route-card{display:flex;min-width:0;height:100%;flex-direction:column}
.transport-route-photo{display:block;width:100%;height:clamp(220px,23vw,290px);object-fit:cover;border-radius:16px;background:#e8eee8}
.transport-route-copy{display:flex;flex:1;flex-direction:column;padding:18px 3px 0}
.transport-route-meta{display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px 14px;margin-bottom:12px;color:#758078;font-size:10px;letter-spacing:.04em}
.transport-route-meta span{display:inline-flex;align-items:center;gap:5px}
.transport-route-meta svg{width:14px;height:14px;color:var(--forest)}
.transport-route-card h2{margin:0;color:var(--ink);font-size:clamp(1.55rem,2.4vw,2rem);line-height:1.12}
.transport-route-card h2 span{color:var(--orange)}
.transport-route-description{min-height:48px;margin:12px 0 16px;color:var(--muted);font-size:13px;line-height:1.65}
.transport-route-fares{margin-top:auto}
.transport-route-types{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px}
.transport-route-types .pill{padding:5px 10px;border-color:#dce3db;background:#f5f6ef;color:var(--forest);font-size:10px}
.transport-route-fare{display:flex;flex-wrap:wrap;justify-content:space-between;gap:4px 12px;padding:8px 0;border-top:1px solid var(--line);font-size:11px;color:var(--muted)}
.transport-route-fare strong{color:var(--forest);font-size:12px}
.transport-route-book{display:inline-flex;width:fit-content;align-items:center;gap:10px;margin-top:16px}
.transport-pagination{margin-top:34px}
.transport-pagination nav{display:flex;justify-content:center}
@media(max-width:991px){
    .transport-hero{min-height:650px}
    .transport-hero-content{padding-top:94px}
    .transport-search{grid-template-columns:minmax(0,1fr) minmax(0,1.5fr)}
    .transport-search-button{grid-column:1/-1}
    .transport-route-grid{gap:32px 20px}
}
@media(max-width:767px){
    .transport-hero{min-height:680px}
    .transport-hero-photo{object-position:58% 63%}
    .transport-hero-overlay{background:linear-gradient(90deg,#102f29d9 0%,#102f2980 100%),linear-gradient(0deg,#102f29d9 0%,transparent 70%)}
    .transport-hero-content{gap:34px;padding-top:82px;padding-bottom:24px}
    .transport-hero-copy h1{font-size:clamp(2.65rem,10vw,4rem)}
    .transport-hero-copy p{font-size:14px}
    .transport-search{grid-template-columns:1fr;padding:10px}
    .transport-search-button{grid-column:auto}
    .transport-route-photo{height:240px}
}
@media(max-width:575px){
    .transport-hero{min-height:700px}
    .transport-hero-content{padding-top:65px}
    .transport-route-grid{grid-template-columns:1fr;gap:34px}
    .transport-route-photo{height:250px}
    .transport-route-description{min-height:0}
    .transport-route-card h2{font-size:1.8rem}
}
</style>
