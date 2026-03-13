@extends('layouts.app')

@section('title', 'Terms & Conditions - Kraft Mobility')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/terms-and-conditions.css') }}" />
@endpush

@section('content')
    <section class="terms-hero">
        <img src="{{ asset('assets/images/About-us-bg.jpg') }}" alt="Terms and Conditions Background" class="hero-image" />
        <div class="hero-overlay"></div>
        <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
            <h1>TERMS & CONDITIONS</h1>
        </div>
    </section>

    <section class="terms-content-section">
        <div class="terms-container">
            <div class="terms-intro">
                <p>Welcome to the website of <strong>Kraft Mobility</strong> (<a href="http://www.kraftmobility.in">www.kraftmobility.in</a>). By accessing or using this website, you agree to comply with the following Terms and Conditions.</p>
            </div>

            <div class="terms-grid">
                <div class="terms-item">
                    <h2>1. Website Purpose</h2>
                    <p>The website provides general information about the relocation, visa, and immigration consulting services offered by Kraft Mobility.</p>
                    <p>The website does not sell products or process online transactions.</p>
                </div>

                <div class="terms-item">
                    <h2>2. Use of the Website</h2>
                    <p>By using this website, you agree that you will:</p>
                    <ul>
                        <li>Use the website only for lawful purposes</li>
                        <li>Not attempt to gain unauthorized access to website systems</li>
                        <li>Not misuse or disrupt website functionality</li>
                        <li>Not reproduce or distribute website content without permission</li>
                    </ul>
                </div>

                <div class="terms-item">
                    <h2>3. Intellectual Property</h2>
                    <p>All content on this website including text, graphics, logos, images, and design elements are the intellectual property of Kraft Mobility unless otherwise stated.</p>
                    <p>Unauthorized reproduction, distribution, or modification of website content is prohibited.</p>
                </div>

                <div class="terms-item">
                    <h2>4. Service Information</h2>
                    <p>Information provided on this website regarding relocation, immigration, or visa processes is for general informational purposes only.</p>
                    <p>Actual service terms may vary depending on the client agreement or engagement contract.</p>
                </div>

                <div class="terms-item">
                    <h2>5. No Guarantee of Immigration Outcomes</h2>
                    <p>Visa approvals, work permits, or immigration decisions are determined solely by government authorities and immigration departments of respective countries.</p>
                    <p>Kraft Mobility provides consulting and assistance services but does not guarantee visa approvals or immigration outcomes.</p>
                </div>

                <div class="terms-item">
                    <h2>6. Limitation of Liability</h2>
                    <p>Kraft Mobility shall not be liable for any direct, indirect, incidental, or consequential damages arising from:</p>
                    <ul>
                        <li>Use or inability to use this website</li>
                        <li>Reliance on website information</li>
                        <li>Third-party services or links</li>
                    </ul>
                </div>

                <div class="terms-item">
                    <h2>7. Third-Party Links</h2>
                    <p>Our website may contain links to third-party websites. These links are provided for convenience only, and Kraft Mobility does not control or endorse the content of external websites.</p>
                </div>

                <div class="terms-item">
                    <h2>8. Changes to Terms</h2>
                    <p>We reserve the right to modify these Terms and Conditions at any time. Updates will be posted on this page.</p>
                </div>

                <div class="terms-item">
                    <h2>9. Governing Law</h2>
                    <p>These Terms shall be governed by and interpreted in accordance with the laws of India.</p>
                    <p>Any disputes shall fall under the jurisdiction of courts located in Bangalore, India.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
