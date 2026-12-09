<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{csrf_token()}}">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title','Dashboard') · {{$site['company_name']??'Sparkling Tours'}}</title>
    <link rel="icon" type="image/png" href="{{asset('images/logo.png')}}">
    <link rel="apple-touch-icon" href="{{asset('images/logo.png')}}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="admin-page">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="navbar-brand admin-brand" href="{{route('admin.dashboard')}}">
                @if(!empty($site['logo_path']))
                    <img class="admin-sidebar-logo" src="{{asset($site['logo_path'])}}" alt="">
                @else
                    <span class="brand-mark">s</span>
                @endif
                <span>{{$site['company_name']??'Sparkling Tours'}}<span class="brand-sub">Admin dashboard</span></span>
            </a>
            <nav class="admin-sidebar-nav" aria-label="Admin navigation">
                <a class="sidebar-link @if(request()->routeIs('admin.dashboard')) is-active @endif" href="{{route('admin.dashboard')}}">Dashboard</a>
                @if(auth()->user()->isAdmin())
                    <a class="sidebar-link @if(request()->routeIs('admin.content')) is-active @endif" href="{{route('admin.content')}}">Add contents</a>
                    <a class="sidebar-link @if(request()->routeIs('admin.hero-images*')) is-active @endif" href="{{route('admin.hero-images')}}">Hero images</a>
                @endif
                <a class="sidebar-link @if(request()->routeIs('admin.bookings.*','admin.invoices.*')) is-active @endif" href="{{route('admin.bookings.index')}}">Bookings</a>
                @if(auth()->user()->isAdmin())
                    <a class="sidebar-link @if(request()->routeIs('admin.staff')) is-active @endif" href="{{route('admin.staff')}}">Add users</a>
                    <a class="sidebar-link @if(request()->routeIs('admin.settings')) is-active @endif" href="{{route('admin.settings')}}">Settings</a>
                @endif
                <a class="sidebar-link @if(request()->routeIs('admin.profile*')) is-active @endif" href="{{route('admin.profile')}}">Profile</a>
                <form action="{{route('logout')}}" method="post" class="sidebar-logout">
                    @csrf
                    <button class="sidebar-link" type="submit">Log out</button>
                </form>
            </nav>
        </aside>
        <div class="admin-main">
            <header class="admin-top">
                <div class="admin-top-heading">
                    <button type="button" class="btn btn-sm btn-outline-primary admin-mobile-toggle" data-admin-toggle aria-expanded="false">Menu</button>
                    <span>@yield('title','Dashboard')</span>
                </div>
                <div class="admin-top-user">
                    <span>{{auth()->user()->name}} <span class="text-muted">({{auth()->user()->role}})</span></span>
                    <a class="btn btn-outline-primary btn-sm" href="{{route('home')}}" target="_blank" rel="noopener noreferrer">Open website</a>
                </div>
            </header>
            @include('components.messages')
            <main class="admin-content">@yield('content')</main>
        </div>
    </div>
</body>
</html>
