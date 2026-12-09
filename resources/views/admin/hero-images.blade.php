@extends('layouts.admin')
@section('title','Homepage hero images')
@section('content')
<h1>Homepage hero images</h1>
<p>Replace any of the photos shown in the homepage hero slideshow.</p>
<div class="admin-card">
    <form method="post" enctype="multipart/form-data" action="{{route('admin.hero-images.save')}}">
        @csrf
        <div class="row g-4">
            @foreach(config('tourism.home_hero_images') as $index => $defaultImage)
                @php($field = 'hero_slide_'.($index + 1))
                <div class="col-md-6 col-xl-4">
                    <label class="form-label" for="{{$field}}">Hero image {{$index + 1}}</label>
                    <img class="card-photo mb-2" src="{{asset($settings[$field.'_path'] ?? 'images/'.$defaultImage)}}" alt="">
                    <input class="form-control @error($field)is-invalid @enderror" type="file" id="{{$field}}" name="{{$field}}" accept="image/jpeg,image/png,image/gif,image/bmp,image/webp,image/avif">
                    @error($field)<div class="invalid-feedback d-block">{{$message}}</div>@enderror
                </div>
            @endforeach
        </div>
        <button class="btn btn-primary mt-4" type="submit">Save hero images</button>
    </form>
</div>
@endsection
