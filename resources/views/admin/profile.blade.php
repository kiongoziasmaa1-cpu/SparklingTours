@extends('layouts.admin')
@section('title','Profile')
@section('content')
<div class="dashboard-welcome">
    <div>
        <h1>Profile</h1>
        <p>Update your account name, login email or password.</p>
    </div>
</div>
<section class="admin-card profile-card">
    <form method="post" action="{{route('admin.profile.update')}}">
        @csrf
        @method('PATCH')
        <x-input name="name" label="Display name" :value="old('name',$user->name)" :required="true"/>
        <x-input name="email" label="Login email (username)" type="email" :value="old('email',$user->email)" :required="true"/>
        <hr>
        <h2 class="h4">Change password</h2>
        <p>Leave both password fields blank to keep your current password.</p>
        <x-input name="password" label="New password (12+ characters)" type="password" autocomplete="new-password" hint="Use at least 12 characters."/>
        <x-input name="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password"/>
        <button class="btn btn-primary" type="submit">Save profile</button>
    </form>
</section>
@endsection
