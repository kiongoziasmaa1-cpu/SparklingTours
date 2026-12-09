@extends('layouts.admin')
@section('title','Website settings')
@section('content')
<h1>Website settings</h1>
<p>Company details and logo displayed on the website.</p>
@if(blank($settings['notification_email']??null) && blank($settings['email']??null))
    <div class="alert alert-warning" role="alert">Add a Booking notification email or Public email to receive new booking requests. Configure SMTP in the hosting environment for real email delivery.</div>
@else
    <p class="small text-muted">New booking requests are emailed to the Booking notification email; if that is blank, they go to the Public email.</p>
@endif
<div class="admin-card">
    <form method="post" enctype="multipart/form-data" action="{{route('admin.settings')}}">
        @csrf
        <div class="row">
            @foreach(['company_name'=>'Company name','email'=>'Public email','notification_email'=>'Booking notification email','phone'=>'Public phone','whatsapp'=>'WhatsApp number','address'=>'Address','social_twitter'=>'Twitter URL','social_instagram'=>'Instagram URL','social_facebook'=>'Facebook URL'] as $name=>$label)
                <div class="col-md-6"><x-input :name="$name" :label="$label" :type="in_array($name,['email','notification_email'],true)?'email':(in_array($name,['phone','whatsapp'],true)?'tel':'text')" :value="$settings[$name]??''"/></div>
            @endforeach
        </div>
        @foreach([
            'logo'=>['Company logo','logo_id','logo_image','logo_alt'],
        ] as $slot=>[$label,$mediaField,$imageField,$altField])
            <div class="border rounded p-3 mb-3">
                <label class="form-label" for="{{$mediaField}}">{{$label}}</label>
                @if(!empty($settings[$slot.'_path']))
                    <img class="public-site-logo mb-3" src="{{asset($settings[$slot.'_path'])}}" alt="{{$settings['company_name']??'Company logo'}}">
                @endif
                <select class="form-select mb-3" id="{{$mediaField}}" name="{{$mediaField}}">
                    <option value="">Use uploaded image below or leave blank for default</option>
                    @foreach($media as $photo)
                        <option value="{{$photo->id}}" @selected(($settings[$slot.'_path']??'')===$photo->path)>{{$photo->alt}}</option>
                    @endforeach
                </select>
                <label class="form-label" for="{{$imageField}}">Upload or replace</label>
                <input class="form-control mb-2" type="file" id="{{$imageField}}" name="{{$imageField}}" accept="image/jpeg,image/png,image/gif,image/bmp,image/webp,image/avif">
                <input class="form-control" type="text" name="{{$altField}}" maxlength="190" placeholder="Optional; company name will be used if blank">
            </div>
        @endforeach
        <p class="tiny">Mail server credentials, Turnstile keys and production security are configured in the hosting environment, not here.</p>
        <button class="btn btn-primary" type="submit">Save website settings</button>
    </form>
</div>
@endsection
