@extends('layouts.app')

@section('title', 'PR Service - Kraft Mobility')

@push('styles')
<link rel="stylesheet" href="{{ asset('services/services.css') }}">
@endpush

@section('content')

    <section class="destination-service-hero">
      <img
        src="{{ asset('assets/images/pr.bg.png') }}"
        alt="destination Background"
        class="hero-image"
      />

      <!-- <div class="hero-overlay"></div> -->

      <!-- <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
        <h1>ABOUT US</h1>
      </div> -->
    </section>

    <section class="service-intro">
      <div class="intro-container">
        <h1 class="intro-title">Permanent Residency (Immigration Opportunities)</h1>

        <p class="intro-subheading">
          “Permanent Residency Made Easy, Efficient & Error-Free by Kraft
          Mobility Private Limited.”
        </p>

        <p class="intro-text">
          We simplify the complex PR process with expert case handling,
          transparent updates, and 100% compliant documentation. No confusion,
          no delays—only a smooth, predictable pathway to global settlement.
        </p>
      </div>
    </section>

    <section class="destination-details immigration-layout">
      <div class="details-container">
        <div class="detail-row" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img
              src="{{ asset('assets/images/immigration-1.jpg') }}"
              alt="Canada PR Immigration"
            />
          </div>
          <div class="detail-content">
            <span class="country-tag">Top Choice</span>
            <h2>Canada – Permanent Residency</h2>
            <p class="lead-text">
              Your Pathway to a Better Life. Canada is one of the world’s most
              immigrant-friendly nations, offering high-paying jobs (IT,
              Healthcare, Engineering) and a stable future.
            </p>

            <div class="info-grid">
              <div class="info-col">
                <h4 class="sub-label">Why Choose Canada?</h4>
                <ul class="premium-list">
                  <li>Express Entry (Fastest PR System)</li>
                  <li>Provincial Nominee Programs (PNP)</li>
                  <li>Pathway to Citizenship after PR</li>
                  <li>Free Healthcare & Education</li>
                </ul>
              </div>
              <div class="info-col">
                <h4 class="sub-label">Eligibility</h4>
                <ul class="premium-list">
                  <li>Age: 18–45 preferred</li>
                  <li>Education: Diploma/Degree/Master</li>
                  <li>Work Exp: 1+ Years</li>
                  <li>Proof of Funds availability</li>
                </ul>
              </div>
            </div>

            <div class="kraft-help-container">
              <h4 class="kraft-help-title">How We Help You</h4>
              <ul class="kraft-help-grid">
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Profile Assessment
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> IELTS Guidance
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> ECA (Education
                  Assessment)
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Express Entry Creation
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Documentation &
                  Submission
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Job Assistance
                  (Optional)
                </li>
                <li
                  class="kraft-help-item"
                  style="grid-column: span 2; font-weight: 600; color: #c1671d"
                >
                  <span class="kraft-help-icon">★</span> End-to-end Support till
                  Landing
                </li>
              </ul>
            </div>

            <div class="meta-footer">
              <span class="info-badge">⏳ Time: 12–15 Months</span>
              <span class="info-badge outline">Min. IELTS: CLB 6–7</span>
            </div>
          </div>
        </div>

        <div class="detail-row reverse-layout" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img
              src="{{ asset('assets/images/immigration-2.jpg') }}"
              alt="Australia Skilled Migration"
            />
          </div>
          <div class="detail-content">
            <span class="country-tag">High Income</span>
            <h2>Australia – Skilled Migration</h2>
            <p class="lead-text">
              Build your future in a strong economy. Known for high packages
              (AUD 80k – 120k/year) and excellent work-life balance.
            </p>

            <div class="info-grid">
              <div class="info-col">
                <h4 class="sub-label">Why Australia?</h4>
                <ul class="premium-list">
                  <li><strong>Subclasses:</strong> 189, 190, & 491</li>
                  <li>PR leads to Citizenship</li>
                  <li>Free schooling for children</li>
                  <li>Full Healthcare benefits</li>
                  <li>Safe & Modern Lifestyle</li>
                </ul>
              </div>
              <div class="info-col">
                <h4 class="sub-label">Eligibility</h4>
                <ul class="premium-list">
                  <li>Age: Below 45</li>
                  <li>Skilled Occupation List Match</li>
                  <li>Qualification & Work Exp.</li>
                  <li>Points (Minimum 65)</li>
                </ul>
              </div>
            </div>

            <div class="kraft-help-container">
              <h4 class="kraft-help-title">How We Support You</h4>
              <ul class="kraft-help-grid">
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Points Calculation
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Skill Assessment
                  Guidance
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> English Test Support
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> EOI Profile Submission
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> State Nomination
                  Assistance
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Full Documentation
                  Support
                </li>
              </ul>
            </div>

            <div class="meta-footer">
              <span class="info-badge">⏳ Time: 8–10 Months</span>
              <span class="info-badge outline">English: IELTS/PTE</span>
            </div>
          </div>
        </div>

        <div class="detail-row" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img
              src="{{ asset('assets/images/immigration-3.jpg') }}"
              alt="Germany Opportunity Card"
            />
          </div>
          <div class="detail-content">
            <span class="country-tag">No Job Offer Needed</span>
            <h2>Germany Opportunity Card</h2>
            <p class="lead-text">
              The "Chancenkarte" allows you to move to Germany and search for a
              job legally for up to 1 year. Opportunities in IT, Eng,
              Hospitality & Healthcare.
            </p>

            <div class="info-grid">
              <div class="info-col">
                <h4 class="sub-label">Key Benefits</h4>
                <ul class="premium-list">
                  <li>No job offer needed to apply</li>
                  <li>Part-time work allowed (20hrs/wk)</li>
                  <li>Pathway to Work Visa → PR</li>
                  <li>Fast & Simple Process</li>
                </ul>
              </div>
              <div class="info-col">
                <h4 class="sub-label">Requirements</h4>
                <ul class="premium-list">
                  <li>Professional Qual. or Degree</li>
                  <li>Basic German/English Skills</li>
                  <li>Points Selection (Min 6)</li>
                  <li>Financial Proof</li>
                </ul>
              </div>
            </div>

            <div class="kraft-help-container">
              <h4 class="kraft-help-title">Kraft Mobility Helps With</h4>
              <ul class="kraft-help-grid">
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Points Evaluation
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Documentation Guidance
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Application Support
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> CV & Job Market Prep
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> Interview Preparation
                </li>
                <li class="kraft-help-item">
                  <span class="kraft-help-icon">✔</span> End-to-end Assistance
                </li>
              </ul>
            </div>

            <div class="meta-footer">
              <span class="info-badge">⏳ Time: 4–6 Months</span>
              <span class="info-badge outline">Entry: 6 Points</span>
            </div>
          </div>
        </div>

        <div class="detail-row reverse-layout" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img
              src="{{ asset('assets/images/immigration-4.png') }}"
              alt="Why Choose Kraft Mobility"
            />
          </div>
          <div class="detail-content">
            <h2>Why Kraft Mobility?</h2>
            <p class="lead-text">
              15+ years of immigration expertise. We simplify the complex PR
              process with expert case handling and transparent updates.
            </p>

            <ul class="premium-list check-circle">
              <li><strong>Transparent Pricing:</strong> No hidden charges.</li>
              <li>
                <strong>Dedicated Case Officer:</strong> Personal support for
                your file.
              </li>
              <li><strong>Strong Success Record:</strong> Proven results.</li>
              <li>
                <strong>Global Support:</strong> Offices to assist you
                internationally.
              </li>
              <li>
                <strong>Complete Support:</strong> From application to landing.
              </li>
            </ul>

            <div class="contact-card">
              <p class="contact-title">Start Your Journey Today</p>
              <div class="contact-links">
                <a href="tel:+919632006896" class="contact-btn phone"
                  >📞 +91 963 2006 896</a
                >
                <a href="https://www.kraftmobility.in" class="contact-btn web"
                  >🌐 www.kraftmobility.in</a
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection
