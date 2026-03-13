@extends('layouts.app')

@section('title', 'Privacy Policy - Kraft Mobility')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/privacy-policy.css') }}" />
@endpush

@section('content')
    <section class="privacy-hero">
        <img src="{{ asset('assets/images/About-us-bg.jpg') }}" alt="Privacy Policy Background" class="hero-image" />
        <div class="hero-overlay"></div>
        <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
            <h1>PRIVACY POLICY</h1>
        </div>
    </section>

    <section class="privacy-content-section">
        <div class="privacy-container">
            <div class="privacy-intro">
                <p>At <strong>Kraft Mobility</strong>, we value your privacy and are committed to protecting the personal information you share with us through our website <a href="http://www.kraftmobility.in">www.kraftmobility.in</a>.</p>
                <p>This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or interact with our services.</p>
            </div>

            <div class="privacy-grid">
                <div class="privacy-item">
                    <h2>1. Information We Collect</h2>
                    <p>We may collect the following types of information:</p>
                    
                    <h3>Personal Information</h3>
                    <p>When you contact us or submit forms on our website, we may collect:</p>
                    <ul>
                        <li>Name</li>
                        <li>Email address</li>
                        <li>Phone number</li>
                        <li>Company name</li>
                        <li>Job title</li>
                        <li>Any information you provide in your message</li>
                    </ul>

                    <h3>Automatically Collected Information</h3>
                    <p>When you visit our website, certain information may be automatically collected such as:</p>
                    <ul>
                        <li>IP address</li>
                        <li>Browser type</li>
                        <li>Device information</li>
                        <li>Pages visited</li>
                        <li>Time spent on the website</li>
                    </ul>
                    <p>This information helps us improve website performance and user experience.</p>
                </div>

                <div class="privacy-item">
                    <h2>2. How We Use Your Information</h2>
                    <p>We may use the information we collect for the following purposes:</p>
                    <ul>
                        <li>Responding to inquiries and requests</li>
                        <li>Providing relocation and immigration support services</li>
                        <li>Communicating with corporate clients and individuals</li>
                        <li>Improving our website and services</li>
                        <li>Sending service-related updates or information</li>
                        <li>Ensuring security and preventing misuse of the website</li>
                    </ul>
                </div>

                <div class="privacy-item">
                    <h2>3. Sharing of Information</h2>
                    <p>We do not sell or rent personal information.</p>
                    <p>However, we may share information with:</p>
                    <ul>
                        <li>Trusted partner organizations assisting in relocation or immigration processes</li>
                        <li>Service providers that support our website or operations</li>
                        <li>Government authorities or legal entities when required by law</li>
                    </ul>
                </div>

                <div class="privacy-item">
                    <h2>4. International Data Transfers</h2>
                    <p>As part of our global relocation and immigration services, personal information may occasionally be shared with our international partner network to facilitate visa or relocation support.</p>
                </div>

                <div class="privacy-item">
                    <h2>5. Cookies and Tracking Technologies</h2>
                    <p>Our website may use cookies and similar technologies to:</p>
                    <ul>
                        <li>Improve website functionality</li>
                        <li>Analyze website traffic</li>
                        <li>Understand user preferences</li>
                    </ul>
                    <p>Users may disable cookies through their browser settings if they prefer.</p>
                </div>

                <div class="privacy-item">
                    <h2>6. Data Security</h2>
                    <p>We implement appropriate administrative, technical, and organizational measures to protect your personal information from unauthorized access, disclosure, or misuse.</p>
                    <p>However, no internet transmission can be guaranteed to be completely secure.</p>
                </div>

                <div class="privacy-item">
                    <h2>7. Third-Party Links</h2>
                    <p>Our website may contain links to external websites. We are not responsible for the privacy practices or content of such websites.</p>
                </div>

                <div class="privacy-item">
                    <h2>8. Your Rights</h2>
                    <p>Depending on applicable laws, users may request:</p>
                    <ul>
                        <li>Access to personal data</li>
                        <li>Correction of inaccurate information</li>
                        <li>Deletion of personal data where applicable</li>
                    </ul>
                    <p>Requests may be submitted via email.</p>
                </div>

                <div class="privacy-item">
                    <h2>9. Changes to This Policy</h2>
                    <p>We may update this Privacy Policy periodically. Updates will be posted on this page with a revised effective date.</p>
                </div>

                <div class="privacy-item contact-info">
                    <h2>10. Contact Information</h2>
                    <p>If you have any questions regarding this Privacy Policy, please contact:</p>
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

            <div class="privacy-footer">
                <p>This policy aligns with applicable Indian regulations including the <strong>Information Technology Act 2000</strong> and the <strong>Digital Personal Data Protection Act 2023</strong>.</p>
            </div>
        </div>
    </section>
@endsection
