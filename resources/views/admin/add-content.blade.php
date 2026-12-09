@extends('layouts.admin')
@section('title','Add content')
@section('content')
<div class="dashboard-welcome">
    <div>
        <h1>Add content</h1>
        <p>Choose the content to add or manage.</p>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-6 col-xl-4">
        <article class="admin-card content-choice">
            <h2>Homepage hero images</h2>
            <p>Replace the photos in the homepage hero slideshow.</p>
            <a class="btn btn-primary" href="{{route('admin.hero-images')}}">Change hero images</a>
        </article>
    </div>
    <div class="col-md-6 col-xl-4">
        <article class="admin-card content-choice">
            <h2>Gallery</h2>
            <p>Add or manage photos shown in the public gallery.</p>
            <a class="btn btn-primary" href="{{route('admin.gallery')}}">Open gallery</a>
        </article>
    </div>
    <div class="col-md-6 col-xl-4">
        <article class="admin-card content-choice">
            <h2>Transport</h2>
            <p>Add a transport route for travelers to request online.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="{{route('admin.routes.create',['simple'=>1])}}">Add transport route</a>
                <a class="btn btn-outline-primary" href="{{route('admin.routes.index')}}">Manage routes</a>
            </div>
        </article>
    </div>
    <div class="col-md-6 col-xl-4">
        <article class="admin-card content-choice">
            <h2>Tours</h2>
            <p>Add and manage tours shown on the Zanzibar and Mainland pages.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="{{route('admin.catalog.create','tours')}}">Add tour</a>
                <a class="btn btn-outline-primary" href="{{route('admin.catalog.index','tours')}}">Manage tours</a>
            </div>
        </article>
    </div>
    <div class="col-md-6 col-xl-4">
        <article class="admin-card content-choice">
            <h2>Activities</h2>
            <p>Add and manage activities shown on the Zanzibar and Mainland pages.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="{{route('admin.catalog.create','activities')}}">Add activity</a>
                <a class="btn btn-outline-primary" href="{{route('admin.catalog.index','activities')}}">Manage activities</a>
            </div>
        </article>
    </div>
</div>
@endsection
