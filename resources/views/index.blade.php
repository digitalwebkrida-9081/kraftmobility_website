@extends('layouts.app')

@section('title', 'Kraft Mobility - Home')

@section('content')
  <section class="home-hero">
    <img src="{{ asset('assets/images/Home-hero-bg.jpg') }}" alt="Global Future" class="hero-bg-img" />

    <div class="hero-overlay"></div>

    <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
      <h1>Build Your Global Future with Kraft Mobility</h1>

      <p class="hero-services">
        Visa & Immigration • Relocation • House Hold Good Shipment •
        Expatriate Tax Advisory • Travel Assistance
      </p>

      <p class="hero-description">
        We help professionals, students, and families relocate worldwide with
        seamless documentation, expert guidance, and transparent processes.
      </p>

      <div class="hero-buttons">
        <!-- <a href="#" class="btn btn-outline">Check Eligibility</a> -->
        <a href="{{ route('contact') }}" class="btn btn-primary">Book Free Consultation</a>
      </div>
    </div>
  </section>

    <section class="location-section">
      <div class="location-header" data-aos="fade-down">
        <h2 class="location-title">LOCATION</h2>
        <p class="location-subtitle">Global Reach, Local Expertise</p>
      </div>
      <div class="location-grid">
        <a href="{{ route('locations.mumbai') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img
                src="{{ asset('assets/images/home-mumbai-location.png') }}"
                alt="Mumbai Icon"
              />
            </div>
            <h3 class="city-name">Mumbai</h3>
          </div>
        </a>
        <a href="{{ route('locations.bengaluru') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img
                src="{{ asset('assets/images/bengluru-home-location.png') }}"
                alt="Bengaluru Icon"
              />
            </div>
            <h3 class="city-name">Bengaluru</h3>
          </div>
        </a>
        <a href="{{ route('locations.pune') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img src="{{ asset('assets/images/pune-home-location.png') }}" alt="Pune Icon" />
            </div>
            <h3 class="city-name">Pune</h3>
          </div>
        </a>
        <a href="{{ route('locations.chennai') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img
                src="{{ asset('assets/images/chennai-home-location.png') }}"
                alt="Chennai Icon"
              />
            </div>
            <h3 class="city-name">Chennai</h3>
          </div>
        </a>
        <a href="{{ route('locations.hydrabad') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img
                src="{{ asset('assets/images/hydrabad-home-location.png') }}"
                alt="Hyderabad Icon"
              />
            </div>
            <h3 class="city-name">Hyderabad</h3>
          </div>
        </a>
        <a href="{{ route('locations.delhi') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img
                src="{{ asset('assets/images/delhi-home-location.png') }}"
                alt="Delhi Icon"
              />
            </div>
            <h3 class="city-name">Delhi</h3>
          </div>
        </a>
        <a href="{{ route('locations.ahmedabad') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img
                src="{{ asset('assets/images/ahmedabad-home-location.png') }}"
                alt="Ahmedabad Icon"
              />
            </div>
            <h3 class="city-name">Ahmedabad</h3>
          </div>
        </a>
        <a href="{{ route('locations.kolakata') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img
                src="{{ asset('assets/images/kolakata-home-location.png') }}"
                alt="Kolkata Icon"
              />
            </div>
            <h3 class="city-name">Kolkata</h3>
          </div>
        </a>
        <a href="{{ route('locations.guwahati') }}">
          <div class="city-card" data-aos="fade-up">
            <div class="city-icon">
              <img
                src="{{ asset('assets/images/guwahati-location-icon.png') }}"
                alt="Guwahati Icon"
              />
            </div>
            <h3 class="city-name">Guwahati</h3>
          </div>
        </a>
      </div>
    </section>

  <section class="services-section">
    <div class="services-header" data-aos="fade-down">
      <h2 class="services-title">SERVICES</h2>
      <p class="services-subtitle">Your Needs, Our Expertise</p>
    </div>

    <div class="services-grid">
      <div class="service-card" data-aos="fade-up">
        <div class="card-image">
          <img src="{{ asset('assets/images/service-home-1.jpg') }}" alt="Schengen Visa" />
        </div>
        <div class="card-content">
          <h3>Schengen Visa Assistance</h3>
          <p class="main-desc">Tourist | Business | Family Visit</p>
          <p class="sub-desc">
            Full support—from documentation to appointment & itinerary
            planning.
          </p>
        </div>
      </div>

      <div class="service-card" data-aos="fade-up">
        <div class="card-image">
          <img src="{{ asset('assets/images/service-home-2.jpg') }}" alt="Global Relocation" />
        </div>
        <div class="card-content">
          <h3>Global Relocation Support</h3>
          <p class="main-desc">
            Moving countries made easy—relocation planning, documentation,
            pre-arrival & post-landing assistance
          </p>
        </div>
      </div>

      <div class="service-card" data-aos="fade-up">
        <div class="card-image">
          <img src="{{ asset('assets/images/service-home-3.jpg') }}" alt="Business Visa" />
        </div>
        <div class="card-content">
          <h3>Business & Corporate Visa Solutions</h3>
          <p class="main-desc">
            Tailored solutions for companies sending employees abroad.
          </p>
        </div>
      </div>

      <div class="service-card" data-aos="fade-up">
        <div class="card-image">
          <img src="{{ asset('assets/images/service-home-4.jpg') }}" alt="Documentation Support" />
        </div>
        <div class="card-content">
          <h3>Complete Documentation Support</h3>
          <p class="main-desc">
            SOPs | Cover Letters | Travel Itineraries | Sponsorship Letters
          </p>
          <p class="sub-desc">High accuracy & compliance ensured.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="why-choose-section">
    <div class="circle-decoration top-left">
      <div class="circle-outer"></div>
      <div class="circle-inner"></div>
    </div>
    <div class="circle-decoration bottom-right">
      <div class="circle-outer"></div>
      <div class="circle-inner"></div>
    </div>

    <div class="why-choose-container">
      <div class="why-image-wrapper" data-aos="fade-right">
        <img src="{{ asset('assets/images/why-choose-home.png') }}" alt="Why Choose Kraft Mobility" class="why-img" />
      </div>

      <div class="why-content" data-aos="fade-left">
        <h2 class="why-title">WHY CHOOSE KRAFT MOBILITY?</h2>
        <p class="why-subtitle">We Make Global Relocation Hassle-Free</p>

        <ul class="why-list">
          <li>
            <span class="icon-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            Expert Guidance for All Major Countries
          </li>
          <li>
            <span class="icon-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            Zero Hidden Charges — 100% Transparency
          </li>
          <li>
            <span class="icon-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            Fast Processing & Timely Updates
          </li>
          <li>
            <span class="icon-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            Complete Documentation & File Preparation
          </li>
          <li>
            <span class="icon-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            Dedicated Case Manager for Every Client
          </li>
          <li>
            <span class="icon-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            High Success Rate & Client Satisfaction
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section class="about-home-section">
    <div class="about-home-container">
      <div class="about-text-content" data-aos="fade-right">
        <h2 class="about-title">ABOUT KRAFT MOBILITY</h2>

        <div class="about-subtitle">
          Your Trusted Partner for
          <span class="highlight">Global Mobility & Immigration Solutions</span>
        </div>

        <p class="about-description">
          <span class="highlight-bold">Kraft Mobility Pvt. Ltd.</span> is a
          leading global visa and relocation support company helping
          individuals and professionals move abroad confidently. With years of
          experience, transparent guidance, and 100% documentation support, we
          make your international journey smooth and stress-free.
        </p>

        <ul class="about-features-list">
          <li>
            <span class="custom-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            1000+ Clients Assisted
          </li>
          <li>
            <span class="custom-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            97% Documentation Accuracy
          </li>
          <li>
            <span class="custom-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            End-to-End Support
          </li>
          <li>
            <span class="custom-check"><img src="{{ asset('assets/images/why-choose-icons.svg') }}" alt="why-choose-icons"
                class="why-choose-icons" /></span>
            Fast & Transparent Process
          </li>
        </ul>
      </div>

      <div class="about-image-wrapper" data-aos="fade-left">
        <img src="{{ asset('assets/images/about-us-home.jpg') }}" alt="About Kraft Mobility" class="about-img" />
      </div>
    </div>
  </section>

  <section class="faq-section">
    <h2 class="faq-title">FAQs</h2>

    <div class="faq-container">
      <div class="faq-item" data-aos="fade-up">
        <button class="faq-question">
          <span>Which visas do you help with?</span>
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-answer">
          <p>
            We assist with Tourist, Business, Student, and Family Reunion
            visas for major destinations including the USA, UK, Canada,
            Australia, and Schengen countries.
          </p>
        </div>
      </div>

      <div class="faq-item" data-aos="fade-up">
        <button class="faq-question">
          <span>Do you provide end-to-end documentation?</span>
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-answer">
          <p>
            Yes! We handle everything from filling out application forms and
            writing SOPs/Cover Letters to preparing you for the interview and
            tracking your application status.
          </p>
        </div>
      </div>

      <div class="faq-item" data-aos="fade-up">
        <button class="faq-question">
          <span>How do I start?</span>
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-answer">
          <p>
            Simply click the "Book Free Consultation" button at the top of the
            page or fill out the contact form. Our team will get in touch with
            you within 24 hours.
          </p>
        </div>
      </div>
    </div>
  </section>

    <section class="journey-section" id="contact-form">
  <div class="journey-header" data-aos="fade-down">
    <h2>Start Your Journey, with us</h2>
    <p>Simplifying Transitions, Empowering New Beginnings</p>
  </div>

  <div class="journey-form-container">
    <form class="journey-form" data-aos="fade-up" data-aos-delay="200" action="{{ route('contact.store') }}" method="POST" id="contact-form">
      @csrf
      
      @if(session('success'))
          <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-family: 'Inter', sans-serif; font-size: 16px; font-weight: 500; text-align: center;">
              {{ session('success') }}
          </div>
      @endif
      <div class="form-grid">
        <div class="form-group">
          <label>First Name</label>
          <input type="text" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" />
          @error('first_name')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Last Name</label>
          <input type="text" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" />
          @error('last_name')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Phone Number</label>
          <div class="input-with-icon dropdown-wrapper" id="journey-phone-wrapper">
             <input type="hidden" name="country_code" id="journey_country_code" value="{{ old('country_code', '+91') }}">
            
            <div class="dropdown-trigger" onclick="toggleJourneyDropdown('journey-phone-list')">
              <img src="https://flagcdn.com/w40/in.png" alt="India" id="journey-phone-flag" class="flag-icon">
              <span id="journey-phone-code">+91</span>
              <img class="dropdown-arrow" src="{{ asset('assets/images/dropdown-header-icon.svg') }}" alt="▼" />
            </div>

            <div class="dropdown-list" id="journey-phone-list">
              @foreach(config('countries') as $country)
              <div class="dropdown-item" onclick="selectJourneyPhone('{{ $country['code'] }}', '{{ $country['dial'] }}'); setJourneyCode('{{ $country['dial'] }}')">
                <img src="https://flagcdn.com/w40/{{ $country['code'] }}.png" class="flag-icon"> {{ $country['name'] }} ({{ $country['dial'] }})
              </div>
              @endforeach
            </div>

            <input type="tel" name="phone" id="journey-phone-input" placeholder="Enter Your Contact" value="{{ old('phone') }}" />
          </div>
           @error('phone')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" />
          @error('email')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Company Name</label>
          <input type="text" name="company_name" placeholder="Company Name" value="{{ old('company_name') }}" />
          @error('company_name')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label>Country</label>
          <div class="input-with-icon dropdown-wrapper" id="journey-country-wrapper">
            
            <div class="dropdown-trigger" onclick="toggleJourneyDropdown('journey-country-list')">
              <img src="https://flagcdn.com/w40/in.png" alt="Flag" id="journey-country-flag" class="flag-icon">
              <img class="dropdown-arrow" src="{{ asset('assets/images/dropdown-header-icon.svg') }}" alt="▼" />
            </div>

            <div class="dropdown-list" id="journey-country-list">
              @foreach(config('countries') as $country)
              <div class="dropdown-item" onclick="selectJourneyCountry('{{ $country['code'] }}', '{{ addslashes($country['name']) }}')">
                <img src="https://flagcdn.com/w40/{{ $country['code'] }}.png" class="flag-icon"> {{ $country['name'] }}
              </div>
              @endforeach
            </div>

            <input type="text" name="country" id="journey-country-input" placeholder="Country Name" value="{{ old('country') }}" />
          </div>
          @error('country')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group full-width">
          <label>Requirement</label>
          <textarea name="requirement" placeholder="Other Requirement Details...">{{ old('requirement') }}</textarea>
          @error('requirement')
            <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <button type="submit" class="btn-submit">Submit</button>
    </form>
  </div>
</section>
@endsection

@push('scripts')
<script>
    function setJourneyCode(code) {
        document.getElementById('journey_country_code').value = code;
    }
    // Initialize flag/code based on old input if exists
    document.addEventListener("DOMContentLoaded", function () {
        const oldCode = "{{ old('country_code', '+91') }}";
        const codeMap = {
            @foreach(array_reverse(config('countries')) as $country)
            '{{ $country['dial'] }}': '{{ $country['code'] }}',
            @endforeach
            '+91': 'in',
            '+1': 'us',
            '+44': 'gb'
        };
        const countryCode = codeMap[oldCode] || 'in';
        
        // Use the existing selectJourneyPhone to set UI
        if(typeof selectJourneyPhone === 'function') {
             selectJourneyPhone(countryCode, oldCode);
        }
        document.getElementById('journey_country_code').value = oldCode;
        
        const countryNameMap = {
            @foreach(config('countries') as $country)
            "{!! strtolower(addslashes($country['name'])) !!}": "{{ $country['code'] }}",
            @endforeach
        };

        const journeyCountryInput = document.getElementById('journey-country-input');
        const journeyCountryFlag = document.getElementById('journey-country-flag');

        if(journeyCountryInput && journeyCountryFlag) {
            journeyCountryInput.addEventListener('input', function() {
                const typedName = this.value.trim().toLowerCase();
                if(countryNameMap[typedName]) {
                    journeyCountryFlag.src = `https://flagcdn.com/w40/${countryNameMap[typedName]}.png`;
                }
            });

            const oldCountry = "{{ old('country') }}";
            if(oldCountry) {
                journeyCountryInput.value = oldCountry;
                const typedName = oldCountry.trim().toLowerCase();
                if(countryNameMap[typedName]) {
                    journeyCountryFlag.src = `https://flagcdn.com/w40/${countryNameMap[typedName]}.png`;
                }
            }
        }
    });
</script>
@endpush
