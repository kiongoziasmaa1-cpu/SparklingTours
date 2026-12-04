@extends('layouts.public')

@section('content')
<section class="section-pad home-contact-section" aria-labelledby="contact-heading">
    <img class="contact-page-backdrop" src="{{ asset('images/nungwi.jpg') }}" alt="" aria-hidden="true" fetchpriority="high">
    <div class="container">
        <div class="home-contact">
            <div class="home-contact-visual">
                <img src="{{ asset('images/2.jpg') }}" alt="" fetchpriority="high">
                <div class="home-contact-visual-shade"></div>
                <div class="home-contact-title">
                    <span class="home-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m21 3-7.2 18-3.7-7.1L3 10.2 21 3Zm-10.9 10.9L21 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <h1 id="contact-heading">Contact us</h1>
                </div>
            </div>
            <div class="home-contact-form-wrap">
                <form class="home-contact-form" method="post" action="{{ route('contact') }}">
                    @csrf
                    <x-input name="name" label="Full name" :required="true" maxlength="150" autocomplete="name"/>
                    <x-input name="email" label="Email address" type="email" :required="true" maxlength="190" autocomplete="email"/>
                    <div class="mb-3">
                        <label class="form-label" for="contact-message">Your message <span aria-hidden="true">*</span></label>
                        <textarea class="form-control @error('message') is-invalid @enderror" id="contact-message" name="message" rows="4" required minlength="10" maxlength="3000">{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-check home-contact-terms">
                        <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" value="1" id="contact-terms" required @checked(old('terms'))>
                        <label class="form-check-label" for="contact-terms">I have read the <a href="{{ route('pages.show', 'privacy') }}">privacy notice</a>.</label>
                        @error('terms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @include('components.captcha', ['action' => 'contact'])
                    <button class="btn home-contact-submit" type="submit">Send your enquiry <span aria-hidden="true">→</span></button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
