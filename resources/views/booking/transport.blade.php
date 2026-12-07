@extends('layouts.public')
@section('title','Book transport: '.$route->name)
@section('content')
<header class="page-intro">
    <div class="container">
        <div class="eyebrow">{{$route->region->name}} / Transport</div>
        <h1>{{$route->origin}}<br><span class="route-arrow">→</span> {{$route->destination}}</h1>
        <p class="mt-3">Approximately {{$route->duration_minutes}} minutes. {{$route->description}}</p>
    </div>
</header>
<section class="container section-pad">
    <div class="row g-4">
        <div class="col-lg-8">
            <form action="{{route('transport.review')}}" method="post">
                @csrf
                <input type="hidden" name="route_id" value="{{$route->id}}">
                <section class="form-panel">
                    <div class="step-label">01 / Your transfer</div>
                    <h2 class="mt-2">Choose how you travel</h2>
                    <label class="form-label" for="fare">Vehicle / transport type *</label>
                    <select class="form-select mb-3" id="fare" name="fare_id" required>
                        <option value="">Choose a transport type</option>
                        @foreach($route->activeFares as $fare)
                            <option value="{{$fare->id}}" data-return="{{$fare->getRawOriginal('return_price')!==null?1:0}}" @selected(old('fare_id')==$fare->id)>
                                {{$fare->vehicleType->name}} · {{str_replace('_',' ',$fare->pricing_basis)}} · capacity {{$fare->capacity}}
                            </option>
                        @endforeach
                    </select>
                    <div class="row">
                        <div class="col-md-6"><x-input name="pickup_at" label="Pickup date and time" type="datetime-local" :required="true"/></div>
                        @if($route->activeFares->contains(fn($f)=>$f->getRawOriginal('return_price')!==null))
                            <div class="col-md-6" data-return-section><x-input name="return_at" label="Return date and time (optional)" type="datetime-local" hint="Only select a return if your chosen fare offers one."/></div>
                        @endif
                        <div class="col-md-4"><x-input name="adults" :label="__('ui.adults')" type="number" value="1" min="1" max="100" :required="true"/></div>
                        <div class="col-md-4"><x-input name="children" :label="__('ui.children')" type="number" value="0" min="0" max="100" :required="true"/></div>
                        <div class="col-md-4"><x-input name="luggage" label="Luggage bags" type="number" value="0" min="0" max="200" :required="true"/></div>
                        <div class="col-md-6"><x-input name="pickup_details" :label="'Pickup details within '.$route->origin" :required="true" maxlength="250"/></div>
                        <div class="col-md-6"><x-input name="dropoff_details" :label="'Drop-off details within '.$route->destination" :required="true" maxlength="250"/></div>
                        <div class="col-md-6"><x-input name="arrival_number" label="Arrival flight / ferry number (optional)" maxlength="60"/></div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="transfer-currency">Invoice currency</label>
                            <select class="form-select" name="currency" id="transfer-currency">
                                <option value="TZS">TZS</option>
                                <option value="USD" @selected(old('currency')==='USD')>USD</option>
                            </select>
                        </div>
                    </div>
                    <p class="tiny">Service times are local Tanzania time (UTC+3). Minimum advance booking: {{$route->cutoff_hours}} hour(s).</p>
                    @foreach($route->activeFares as $fare)
                        <div class="summary-line">
                            <span>{{$fare->vehicleType->name}} · {{$fare->luggage_allowance===null?'Luggage by arrangement':$fare->luggage_allowance.' bags per vehicle/craft'}}@if($fare->multiple_vehicles) · up to {{$fare->maximum_vehicles}} vehicles @endif</span>
                            <span>{{$fare->getRawOriginal('return_price')===null?'One way only':'Return available'}}</span>
                        </div>
                    @endforeach
                </section>
                <section class="form-panel">
                    <div class="step-label">02 / Your details</div>
                    <h2 class="mt-2">How can we reach you?</h2>
                    @include('booking.contact-fields')
                </section>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="terms" value="1" id="transport-terms" required @checked(old('terms'))>
                    <label class="form-check-label" for="transport-terms">I have read the <a href="{{route('pages.show','privacy')}}">privacy notice</a> and <a href="{{route('pages.show','terms')}}">booking terms</a>.</label>
                </div>
                <div class="hp-field" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off" aria-label="Leave empty"></div>
                <button type="submit" class="btn btn-primary">{{__('ui.review')}} →</button>
            </form>
        </div>
        <aside class="col-lg-4">
            <div class="sticky-summary">
                <div class="eyebrow">Your transfer</div>
                <h3 class="serif">A clear route.<br>A comfortable connection.</h3>
                <p class="small preline">{{$route->instructions}}</p>
                <strong class="tiny">Included</strong>
                <p class="small preline">{{$route->inclusions}}</p>
                <strong class="tiny">Excluded</strong>
                <p class="small preline">{{$route->exclusions}}</p>
                <p class="tiny mb-0">Our team will check availability and contact you with the arrangements.</p>
            </div>
        </aside>
    </div>
</section>
@endsection
