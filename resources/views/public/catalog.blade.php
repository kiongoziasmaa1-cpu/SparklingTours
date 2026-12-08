@extends('layouts.public')
@section('title',($region?->name??'Tanzania and Zanzibar').' · '.ucwords(str_replace('-',' ',$category)))
@section('content')
@unless($category === 'tours')
    <header class="page-intro"><div class="container"><div class="eyebrow">{{$region?->name??'Tanzania Mainland & Zanzibar'}}</div><h1>{{__('ui.'.$category)}}</h1><p class="mt-3">Choose an experience, explore the details and let us help with the arrangements.</p></div></header>
@endunless
@if($category === 'tours')
    <section class="container pt-4 pb-5">
        <h1 class="mb-4">Tours</h1>
        <div class="row g-4">
            @forelse($tours as $item)<div class="col-md-6 col-lg-4">@include('components.tour-card')</div>
            @empty<div class="col-12"><p class="data-empty">Tours for this region are being prepared.</p></div>@endforelse
        </div>
        <div class="mt-4">{{$tours->links()}}</div>
        <h2 class="mt-5 mb-4">Activities</h2>
        <div class="row g-4">
            @forelse($activities as $item)<div class="col-md-6 col-lg-4">@include('components.tour-card')</div>
            @empty<div class="col-12"><p class="data-empty">Activities for this region are being prepared.</p></div>@endforelse
        </div>
        <div class="mt-4">{{$activities->links()}}</div>
    </section>
@else
    <div class="container section-pad"><div class="row g-4">@forelse($items as $item)<div class="col-md-6 col-lg-4">@include('components.tour-card')</div>@empty<div class="data-empty">Our team is preparing these experiences. <a href="{{route('contact')}}">Tell us what you have in mind.</a></div>@endforelse</div><div class="mt-4">{{$items->links()}}</div></div>
@endif
@endsection
