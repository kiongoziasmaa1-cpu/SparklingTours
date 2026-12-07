@extends('layouts.public')
@section('title','Review your request')
@section('content')
<header class="page-intro">
    <div class="container">
        <div class="eyebrow">One last look</div>
        <h1>{{__('ui.review')}}</h1>
        <p class="mt-3">{{$draft['kind']==='tour'?'Your tour and stay preferences':'Your independent transport request'}}</p>
    </div>
</header>
<section class="container section-pad">
    <div class="row g-4">
        <div class="col-lg-8">
            @if($priceChanged??false)
                <div class="alert alert-warning" role="alert">A service or availability condition changed. Please review these updated details.</div>
            @endif
            <div class="form-panel">
                <h2>Your selected services</h2>
                @foreach($draft['quote']['lines'] as $line)
                    <div class="summary-line">
                        <span>{{$line['description']}}<small class="d-block text-muted">{{$line['quantity']}} × {{str_replace('_',' ',$line['unit'])}}</small></span>
                    </div>
                @endforeach
                @if($draft['kind']==='transport')
                    <div class="summary-line"><span>Passengers / vehicles</span><strong>{{$draft['data']['adults']+$draft['data']['children']}} / {{$draft['quote']['vehicles']}}</strong></div>
                    <p class="small mt-3">Pickup: {{str_replace('T',' ',$draft['data']['pickup_at'])}} (Tanzania time)<br>{{$draft['data']['pickup_details']}} → {{$draft['data']['dropoff_details']}}</p>
                @else
                    <p class="small mt-3">{{$draft['data']['start_date']}} to {{$draft['data']['end_date']}} · {{$draft['data']['adults']}} adult(s), {{$draft['data']['children']}} child(ren)</p>
                @endif
            </div>
            @if(!empty($draft['data']['needs_accommodation']))
                <div class="form-panel">
                    <span class="status-badge">Accommodation: pending arrangement</span>
                    <h2 class="mt-3">Your stay preferences</h2>
                    @php($a=$draft['data']['accommodation'])
                    <p class="small">{{$a['check_in']}} to {{$a['check_out']}} · {{$a['rooms']}} room(s) · {{$a['adults']}} adult(s), {{$a['children']}} child(ren)</p>
                    @foreach(['type'=>'Accommodation type','class'=>'Class','location'=>'Preferred area','room'=>'Room type','meal'=>'Meal plan'] as $group=>$label)
                        <div class="summary-line"><span>{{$label}}</span><strong>{{empty($a[$group.'_id'])?'Not sure':\App\Models\PreferenceOption::find($a[$group.'_id'])?->label}}</strong></div>
                    @endforeach
                    <p class="small mt-3">{{$a['location_details']??''}}<br>{{$a['notes']??''}}</p>
                    <p class="small">Our guide will review your accommodation preferences with you.</p>
                </div>
            @endif
            <div class="form-panel">
                <h2>Your contact details</h2>
                <p class="mb-0">{{$draft['data']['name']}}<br>{{$draft['data']['email']}}<br>{{$draft['data']['phone']}} · {{$draft['data']['country']}}</p>
                @if(!empty($draft['data']['special_requests']))<p class="small mt-3">{{$draft['data']['special_requests']}}</p>@endif
            </div>
        </div>
        <aside class="col-lg-4">
            <div class="sticky-summary">
                <div class="eyebrow">Ready for our team to review?</div>
                <h3 class="serif">Send your request.</h3>
                <p class="small mt-3">We’ll check service availability and contact you to confirm the arrangements.</p>
                <form method="post" action="{{route('bookings.submit',$draft['kind'])}}" data-once>
                    @csrf
                    <input type="hidden" name="draft_id" value="{{$draftId}}">
                    @include('components.captcha',['action'=>$draft['kind'].'_booking'])
                    <button class="btn btn-primary w-100 mt-3" type="submit">{{__('ui.submit')}}</button>
                </form>
                <a class="btn btn-link btn-sm mt-2" href="{{route('bookings.edit',$draftId)}}">← Change my details</a>
                <p class="tiny mt-3 mb-0">Submitting this request starts a review. Reservation confirmation follows after supplier and payment arrangements are agreed.</p>
            </div>
        </aside>
    </div>
</section>
@endsection
