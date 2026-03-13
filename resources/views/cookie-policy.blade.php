@extends('layouts.app')

@section('title', 'Cookie Policy - Kraft Mobility')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/cookies-info.css') }}" />
@endpush

@section('content')
    <section class="cookies-info-hero">
        <img src="{{ asset('assets/images/About-us-bg.jpg') }}" alt="Cookie Policy Background" class="hero-image" />
        <div class="hero-overlay"></div>
        <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
            <h1>COOKIE POLICY</h1>
        </div>
    </section>

    <section class="cookies-info-section">
        <div class="cookies-info-container">
            <div class="cookies-info-intro" data-aos="fade-up">
                <h2>Cookie Policy</h2>
                <p>This Cookie Policy explains how <strong>Kraft Mobility</strong> uses cookies and similar technologies on
                    <a href="http://www.kraftmobility.in">www.kraftmobility.in</a>.
                </p>
            </div>

            <div class="cookies-info-grid">
                <div class="cookies-info-item" data-aos="fade-up">
                    <h2>What Are Cookies</h2>
                    <p>Cookies are small text files stored on your device when you visit a website. They help improve
                        website functionality and user experience.</p>
                </div>

                <div class="cookies-info-item" data-aos="fade-up">
                    <h2>How We Use Cookies</h2>
                    <p>We may use cookies to:</p>
                    <ul>
                        <li>Analyze website traffic</li>
                        <li>Understand user behavior</li>
                        <li>Improve website performance</li>
                        <li>Remember user preferences</li>
                    </ul>
                </div>

                <div class="cookies-info-item" data-aos="fade-up">
                    <h2>Third-Party Cookies</h2>
                    <p>Some cookies may be placed by third-party services such as analytics providers. These cookies help us
                        understand how visitors interact with our website.</p>
                </div>

                <div class="cookies-info-item" data-aos="fade-up">
                    <h2>Managing Cookies</h2>
                    <p>Users can manage or disable cookies through their browser settings. Disabling cookies may affect
                        certain website functionalities.</p>
                </div>

                <div class="cookies-info-item contact-info" data-aos="fade-up">
                    <h2>Contact Information</h2>
                    <address>
                        <strong>Kraft Mobility</strong><br>
                        No 186, 8th Main, Laughing Waters<br>
                        Siddapura, Whitefield<br>
                        Bangalore – 560066<br>
                        India<br>
                        Email: <a href="mailto:info@kraftmobility.in">info@kraftmobility.in</a><br>
                        Phone: <a href="tel:+919632006896">+91-9632006896</a>
                    </address>
                </div>
            </div>

            <div class="cookies-info-footer" data-aos="fade-in">
                <p>Last Updated: {{ date('F Y') }}</p>
            </div>
        </div>
    </section>
@endsection