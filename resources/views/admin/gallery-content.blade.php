@extends('layouts.admin')
@section('title','Gallery')
@section('content')
<div class="dashboard-welcome">
    <h1>Gallery</h1>
</div>
<div class="admin-card">
    <h2>Add gallery photo</h2>
    <form method="post" enctype="multipart/form-data" action="{{route('admin.gallery.store')}}" class="row g-3">
        @csrf
        <div class="col-lg-10">
            <label class="form-label" for="gallery-image">Photo</label>
            <input class="form-control" id="gallery-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
            @error('image')<div class="text-danger small">{{$message}}</div>@enderror
        </div>
        <div class="col-lg-2 d-flex align-items-end"><button class="btn btn-primary" type="submit">Upload</button></div>
    </form>
</div>
<div class="admin-card">
    <h2>Manage gallery photos</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Photo</th><th>Description / location</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($photos as $photo)
                <tr>
                    <td><img src="{{$photo->url()}}" alt="{{$photo->alt}}" style="width:120px;height:76px;object-fit:cover;border-radius:8px"></td>
                    <td>
                        <form id="gallery-photo-{{$photo->id}}" method="post" enctype="multipart/form-data" action="{{route('admin.gallery.update',$photo)}}">
                            @csrf @method('PATCH')
                            <label class="form-label small" for="gallery-alt-{{$photo->id}}">Description</label>
                            <input class="form-control mb-2" id="gallery-alt-{{$photo->id}}" name="alt" value="{{$photo->alt}}" maxlength="190" required>
                            <label class="form-label small" for="gallery-location-{{$photo->id}}">Location</label>
                            <input class="form-control mb-2" id="gallery-location-{{$photo->id}}" name="location" value="{{$photo->location}}" maxlength="120">
                            <label class="form-label small" for="gallery-replace-{{$photo->id}}">Replace photo</label>
                            <input class="form-control" id="gallery-replace-{{$photo->id}}" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                            <label class="form-label small mt-2" for="gallery-order-{{$photo->id}}">Display order</label>
                            <input class="form-control" id="gallery-order-{{$photo->id}}" type="number" name="sort_order" min="0" max="10000" value="{{$photo->sort_order}}" required>
                        </form>
                    </td>
                    <td>{{$photo->sort_order}}</td>
                    <td class="text-nowrap">
                        <button class="btn btn-outline-primary btn-sm mb-2" type="submit" form="gallery-photo-{{$photo->id}}">Save</button>
                        <form method="post" action="{{route('admin.gallery.destroy',$photo)}}" onsubmit="return confirm('Remove this photo from the public gallery?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="data-empty">No gallery photos yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{$photos->links()}}
</div>
@endsection
