@extends('layouts.app')

@section('title', 'Website Disclaimer - Kraft Mobility')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/website-disclaimer.css') }}" />
@endpush

@section('content')
    <section class="disclaimer-hero">
        <img src="{{ asset('assets/images/About-us-bg.jpg') }}" alt="Website Disclaimer Background" class="hero-image" />
        <div class="hero-overlay"></div>
        <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
            <h1>WEBSITE DISCLAIMER</h1>
        </div>
    </section>

    <section class="disclaimer-content-section">
        <div class="disclaimer-container">
            <div class="disclaimer-intro" data-aos="fade-up">
                <h2>Website Disclaimer</h2>
                <p>The information provided on the website of <strong>Kraft Mobility</strong> is for general informational purposes only.</p>
                <p>While we strive to keep information accurate and up to date, we make no guarantees regarding completeness, reliability, or accuracy.</p>
            </div>

            <div class="disclaimer-grid">
                <div class="disclaimer-item" data-aos="fade-up">
                    <h2>Immigration & Visa Services Disclaimer</h2>
                    <p>Kraft Mobility provides relocation, immigration coordination, and visa support services to corporate clients and individuals. Our services include advisory assistance, documentation support, and coordination with relevant authorities and partner organizations.</p>
                    <p>However, users of this website acknowledge and agree to the following:</p>
                    
                    <ol>
                        <li>
                            <strong>1. Government Authority Decisions</strong>
                            All visa approvals, immigration permissions, residence permits, and work authorizations are granted solely at the discretion of the respective government authorities, embassies, or consulates.
                        </li>
                        <li>
                            <strong>2. No Guarantee of Approval</strong>
                            Kraft Mobility does not guarantee the approval of any visa, work permit, immigration status, or related application.
                        </li>
                        <li>
                            <strong>3. Regulatory Changes</strong>
                            Immigration laws, policies, eligibility criteria, and documentation requirements may change at any time without prior notice. Kraft Mobility shall not be responsible for any delays, rejections, or changes resulting from such regulatory modifications.
                        </li>
                        <li>
                            <strong>4. Processing Time Variability</strong>
                            Visa and immigration processing timelines depend on the relevant government authorities and may vary significantly depending on the destination country and application type.
                        </li>
                        <li>
                            <strong>5. Third-Party Service Providers</strong>
                            Certain services may be delivered in collaboration with trusted international partners, legal advisors, or relocation specialists. Kraft Mobility is not responsible for the actions, omissions, or decisions of third-party authorities or agencies.
                        </li>
                        <li>
                            <strong>6. Information Accuracy</strong>
                            While we strive to keep the information on this website accurate and updated, the content is provided for general informational purposes only and should not be considered legal advice.
                        </li>
                        <li>
                            <strong>7. Client Responsibility</strong>
                            Applicants remain responsible for ensuring the accuracy, authenticity, and completeness of all information and documents submitted as part of immigration or visa applications.
                        </li>
                    </ol>
                </div>

                <div class="disclaimer-item" data-aos="fade-up">
                    <h2>External Links Disclaimer</h2>
                    <p>Our website may contain links to external websites. Kraft Mobility is not responsible for the content, policies, or practices of third-party websites.</p>
                </div>

                <div class="disclaimer-item" data-aos="fade-up">
                    <h2>Professional Advice Disclaimer</h2>
                    <p>The content on this website should not be considered legal or immigration advice. Users are encouraged to seek professional consultation for specific immigration matters.</p>
                </div>
            </div>

            <div class="disclaimer-footer" data-aos="fade-in">
                <p>Last Updated: {{ date('F Y') }}</p>
            </div>
        </div>
    </section>
@endsection
