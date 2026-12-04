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
            <h2>Gallery</h2>
            <p>Add or manage photos shown in the public gallery.</p>
            <a class="btn btn-primary" href="{{route('admin.gallery')}}">Open gallery</a>
        </article>
    </div>
    <div class="col-md-6 col-xl-4">
        <article class="admin-card content-choice">
            <h2>Transport</h2>
            <p>Add routes with vehicle options and fares.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="{{route('admin.routes.create',['simple'=>1])}}">Add transport</a>
                <a class="btn btn-outline-primary" href="{{route('admin.routes.index')}}">Manage routes</a>
            </div>
        </article>
    </div>
    @foreach(['destinations'=>'Destinations','tours'=>'Tours','activities'=>'Activities','food'=>'Food'] as $type=>$label)
        <div class="col-md-6 col-xl-4">
            <article class="admin-card content-choice">
                <h2>{{$label}}</h2>
                <p>Add and manage {{$label}} available to website visitors.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary" href="{{route('admin.catalog.create',$type)}}">Add</a>
                    <a class="btn btn-outline-primary" href="{{route('admin.catalog.index',$type)}}">Manage</a>
                </div>
            </article>
        </div>
    @endforeach
</div>
@endsection
