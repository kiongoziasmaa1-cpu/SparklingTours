@extends('layouts.admin')
@section('title','Add transport route')
@section('content')
<div class="eyebrow">Transport</div>
<h1>Add transport route</h1>
<p>Enter the route, region and approximate travel time.</p>
<div class="admin-card">
    <form method="post" action="{{route('admin.routes.store')}}">
        @csrf
        <input type="hidden" name="simple_add" value="1">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="origin">Origin *</label>
                <input class="form-control @error('origin')is-invalid @enderror" id="origin" name="origin" value="{{old('origin')}}" required maxlength="150">
                @error('origin')<div class="invalid-feedback d-block">{{$message}}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="destination">Destination *</label>
                <input class="form-control @error('destination')is-invalid @enderror" id="destination" name="destination" value="{{old('destination')}}" required maxlength="150">
                @error('destination')<div class="invalid-feedback d-block">{{$message}}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="duration-minutes">Approximate time (minutes) *</label>
                <input class="form-control @error('duration_minutes')is-invalid @enderror" id="duration-minutes" name="duration_minutes" type="number" min="1" max="10000" value="{{old('duration_minutes')}}" required>
                @error('duration_minutes')<div class="invalid-feedback d-block">{{$message}}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="route-region">Region *</label>
                <select class="form-select @error('region_id')is-invalid @enderror" id="route-region" name="region_id" required>
                    <option value="">Choose a region</option>
                    @foreach($regions as $region)
                        <option value="{{$region->id}}" @selected(old('region_id')==$region->id)>{{$region->name}}</option>
                    @endforeach
                </select>
                @error('region_id')<div class="invalid-feedback d-block">{{$message}}</div>@enderror
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Save route</button>
        <a class="btn btn-link" href="{{route('admin.routes.index')}}">Back to routes</a>
    </form>
</div>
@endsection
