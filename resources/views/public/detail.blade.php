@extends('layouts.public')
@section('title',$item->name.' · '.($site['company_name']??'Sparkling Tours'))
@section('description',$item->summary)
@section('content')
<header class="page-intro"><div class="container"><div class="eyebrow">{{$item->region->name}} / {{ucfirst($item->kind)}}</div><h1>{{$item->displayName()}}</h1>@if(in_array($item->kind, ['tour', 'activity'], true))<p class="mt-3 mb-0 tour-description">{{$item->description}}</p>@else<p class="mt-3">{{$item->summary}}</p>@endif</div></header>
<section class="container section-pad" @if(in_array($item->kind, ['tour', 'activity'], true))style="padding-top:32px"@endif><div class="row g-5"><div class="col-lg-8">
    @if($item->kind === 'tour' && $item->images->isNotEmpty())
        <div class="tour-detail-gallery">
            @if($item->media)
                <img class="tour-detail-photo" src="{{$item->media->url()}}" alt="{{$item->media->alt}}" loading="lazy">
            @endif
            @foreach($item->images as $tourImage)
                <img class="tour-detail-photo" src="{{$tourImage->url()}}" alt="{{$tourImage->alt}}" loading="lazy">
            @endforeach
        </div>
    @else
        <img class="tour-detail-photo mb-4" src="{{$item->media?->url()??asset(!empty($site['fallback_path'])?$site['fallback_path']:'images/zanzibar-beach.jpg')}}" alt="{{$item->media?->alt??$site['fallback_alt']??$item->name}}">
    @endif
    @unless(in_array($item->kind, ['tour', 'activity'], true))
        <div class="detail-copy">{{$item->description}}</div>
    @endunless
    @foreach(['itinerary'=>'Your itinerary','inclusions'=>'What’s included','exclusions'=>'What’s excluded','arrangements'=>'What to arrange separately','requirements'=>'Get to know'] as $field=>$label)
        @if($item->$field)<h3 class="mt-4">{{$label}}</h3><div class="detail-copy mt-2">{{$item->$field}}</div>@endif
    @endforeach
    @if($item->transport)<h3 class="mt-4">Transport</h3><div class="detail-copy mt-2">{{$item->transport}}</div>@endif
</div><aside class="col-lg-4"><div class="sticky-summary"><div class="eyebrow">A journey to look forward to</div><p class="small">{{$item->location??$item->region->name}}@if($item->languages)<br>Guide languages: {{$item->languages}}@endif</p><a class="btn btn-primary w-100" href="{{route($item->kind==='tour'?'tour.contact':'tour.book',$item->kind==='tour'?$item->slug:['region'=>$item->region_id])}}">{{$item->kind==='tour'?__('ui.book_now'):__('ui.plan')}}</a><p class="small mt-3 mb-0">We’ll review availability and help you confirm your travel details.</p></div></aside></div></section>
@endsection
