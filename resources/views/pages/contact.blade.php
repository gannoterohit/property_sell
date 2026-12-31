@extends('layouts.public')

@php
    $siteName = \App\Models\Setting::get('website_name', 'ApnaNest');
    $phone = trim((string) \App\Models\Setting::get('contact_phone'));
    $email = trim((string) \App\Models\Setting::get('contact_email'));
    $address = trim((string) \App\Models\Setting::get('company_address'));
    $businessHours = trim((string) \App\Models\Setting::get('business_hours', 'Mon - Sun: 9AM - 8PM'));
@endphp

@section('title', 'Contact Us | ' . $siteName)
@section('description', 'Contact ' . $siteName . ' support for rental listing help, enquiries, complaints and general assistance.')

@section('content')
<div class="contact-page-shell">
    <div class="apna-contact-wrap">
        <div class="apna-contact-hero">
            <div>
                <p class="apna-contact-eyebrow">Support Desk</p>
                <h1>Contact {{ $siteName }}</h1>
                <p class="apna-contact-lead">Need help with a room, owner contact, payment, listing, or complaint? Send the details and our team will review it.</p>
            </div>
            <div class="apna-contact-response-card">
                <strong><i class="fas fa-clock"></i> Typical Response</strong>
                <span>We respond as fast as possible. Most support messages are reviewed during business hours. For fraud or safety concerns, include screenshots and room details.</span>
            </div>
        </div>

        <div class="apna-contact-grid">
            <aside class="apna-contact-aside">
                <div class="apna-contact-card">
                    <h2 class="apna-contact-card-title">Contact Information</h2>
                    <div class="apna-contact-info-list">
                        @if($phone !== '')
                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="apna-contact-info-item">
                            <span class="apna-contact-icon"><i class="fas fa-phone"></i></span>
                            <span class="apna-contact-info-body">
                                <small>Phone</small>
                                <strong>{{ $phone }}</strong>
                            </span>
                        </a>
                        @endif

                        @if($email !== '')
                        <a href="mailto:{{ $email }}" class="apna-contact-info-item">
                            <span class="apna-contact-icon"><i class="fas fa-envelope"></i></span>
                            <span class="apna-contact-info-body">
                                <small>Email</small>
                                <strong>{{ $email }}</strong>
                            </span>
                        </a>
                        @endif

                        @if($address !== '')
                        <div class="apna-contact-info-item">
                            <span class="apna-contact-icon"><i class="fas fa-location-dot"></i></span>
                            <span class="apna-contact-info-body">
                                <small>Location</small>
                                <strong>{{ $address }}</strong>
                            </span>
                        </div>
                        @endif

                        @if($businessHours !== '')
                        <div class="apna-contact-info-item">
                            <span class="apna-contact-icon"><i class="fas fa-clock"></i></span>
                            <span class="apna-contact-info-body">
                                <small>Business Hours</small>
                                <strong>{{ $businessHours }}</strong>
                            </span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="apna-contact-safety-card">
                    <h3><i class="fas fa-shield-halved"></i> Before Paying Anyone</h3>
                    <p>Visit the property, verify owner identity, confirm rent/deposit, and take a receipt for any payment.</p>
                </div>
            </aside>

            <section class="apna-contact-card apna-contact-form-card">
                <div class="apna-contact-form-head">
                    <h2>Send a Message</h2>
                    <p>Add enough detail so support can understand the issue quickly.</p>
                </div>

                <form action="{{ route('pages.contact.store') }}" method="POST" class="apna-contact-form">
                    @csrf
                    @if($errors->any())
                        <div class="apna-contact-alert" role="alert">
                            <p>Please correct the following information:</p>
                            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="apna-contact-row-2">
                        <div class="apna-contact-field">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Your full name">
                            @error('name')<p class="apna-contact-err">{{ $message }}</p>@enderror
                        </div>
                        <div class="apna-contact-field">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="you@example.com">
                            @error('email')<p class="apna-contact-err">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="apna-contact-field">
                        <label for="subject">Subject</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" placeholder="Payment, listing, complaint, or general help">
                        @error('subject')<p class="apna-contact-err">{{ $message }}</p>@enderror
                    </div>

                    <div class="apna-contact-field">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" rows="5" required placeholder="Tell us what happened. Include room title, city, payment/reference details or screenshots context if relevant.">{{ old('message') }}</textarea>
                        @error('message')<p class="apna-contact-err">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="apna-contact-submit">
                        <i class="fas fa-paper-plane"></i>
                        <span>Send Message</span>
                    </button>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
