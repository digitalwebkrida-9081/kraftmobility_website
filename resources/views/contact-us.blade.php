@extends('layouts.app')

@section('title', 'Contact Us - Kraft Mobility')

@push('styles')
  <link rel="stylesheet" href="{{ asset('contact-us.css') }}" />
@endpush

@section('content')
  <section class="contact-section">
    <div class="contact-header">
      <h2>Start Your Journey, with us</h2>
      <p>Simplifying Transitions, Empowering New Beginnings</p>
    </div>

    <div class="contact-container">
      @if(session('success'))
          <div class="alert alert-success" style="color: green; margin-bottom: 20px;">
              {{ session('success') }}
          </div>
      @endif

      <form class="contact-form" action="{{ route('contact.store') }}" method="POST">
        @csrf
        <div class="form-grid">
          <div class="form-group">
            <label for="firstName">First Name</label>
            <input type="text" id="firstName" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" />
             @error('first_name')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
          </div>
          <div class="form-group">
            <label for="lastName">Last Name</label>
            <input type="text" id="lastName" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" />
             @error('last_name')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="phone">Phone Number</label>
            <div class="input-with-icon dropdown-wrapper" id="phone-wrapper">
              <input type="hidden" name="country_code" id="contact_country_code" value="{{ old('country_code', '+91') }}">

              <div class="dropdown-trigger" onclick="toggleDropdown('phone-dropdown')">
                <img src="https://flagcdn.com/w40/in.png" alt="IN" id="selected-phone-flag" class="flag-icon">
                <span id="selected-phone-code">+91</span>
                <img
                  class="dropdown-arrow"
                  src="{{ asset('assets/images/dropdown-header-icon.svg') }}"
                  alt="arrow"
                />
              </div>
              
              <div class="dropdown-list" id="phone-dropdown">
                <div class="dropdown-item" onclick="selectPhone('in', '+91'); setContactCode('+91')">
                  <img src="https://flagcdn.com/w40/in.png" class="flag-icon"> India (+91)
                </div>
                <div class="dropdown-item" onclick="selectPhone('us', '+1'); setContactCode('+1')">
                  <img src="https://flagcdn.com/w40/us.png" class="flag-icon"> USA (+1)
                </div>
                <div class="dropdown-item" onclick="selectPhone('gb', '+44'); setContactCode('+44')">
                  <img src="https://flagcdn.com/w40/gb.png" class="flag-icon"> UK (+44)
                </div>
                 <div class="dropdown-item" onclick="selectPhone('ca', '+1'); setContactCode('+1')">
                  <img src="https://flagcdn.com/w40/ca.png" class="flag-icon"> Canada (+1)
                </div>
              </div>

              <input type="tel" id="phone" name="phone" placeholder="Enter Your Contact" value="{{ old('phone') }}" />
            </div>
             @error('phone')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Email address" value="{{ old('email') }}" />
             @error('email')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="company">Company Name</label>
            <input type="text" id="company" name="company_name" placeholder="Company Name" value="{{ old('company_name') }}" />
             @error('company_name')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="country">Country</label>
            <div class="input-with-icon dropdown-wrapper" id="country-wrapper">
              
              <div class="dropdown-trigger" onclick="toggleDropdown('country-dropdown')">
                 <img src="https://flagcdn.com/w40/in.png" alt="Flag" id="selected-country-flag" class="flag-icon">
                <img
                  class="dropdown-arrow"
                  src="{{ asset('assets/images/dropdown-header-icon.svg') }}"
                  alt="arrow"
                />
              </div>

              <div class="dropdown-list" id="country-dropdown">
                 <div class="dropdown-item" onclick="selectCountry('in', 'India')">
                  <img src="https://flagcdn.com/w40/in.png" class="flag-icon"> India
                </div>
                <div class="dropdown-item" onclick="selectCountry('us', 'USA')">
                  <img src="https://flagcdn.com/w40/us.png" class="flag-icon"> USA
                </div>
                <div class="dropdown-item" onclick="selectCountry('gb', 'United Kingdom')">
                  <img src="https://flagcdn.com/w40/gb.png" class="flag-icon"> United Kingdom
                </div>
                 <div class="dropdown-item" onclick="selectCountry('ca', 'Canada')">
                  <img src="https://flagcdn.com/w40/ca.png" class="flag-icon"> Canada
                </div>
              </div>

              <input type="text" id="country" name="country" placeholder="Country Name" value="{{ old('country') }}" />
            </div>
             @error('country')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group full-width">
          <label for="requirement">Requirement</label>
          <textarea id="requirement" name="requirement" placeholder="Other Requirement Details...">{{ old('requirement') }}</textarea>
           @error('requirement')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-submit">Submit</button>
      </form>

      <div class="contact-info-card">
        <h3>Get in touch with <span>us</span></h3>
        <p class="info-subtitle">You can also reach out to us at</p>

        <div class="info-item">
          <div class="info-icon">📍</div>
          <div class="info-details">
            <h4>Bangalore, India</h4>
            <p>Bangalore, India</p>
          </div>
        </div>

        <div class="info-item">
          <div class="info-icon">📞</div>
          <div class="info-details">
            <h4>Call Us On</h4>
            <p>+91 96320 06896</p>
          </div>
        </div>

        <div class="info-item">
          <div class="info-icon">✉️</div>
          <div class="info-details">
            <h4>Mail Us @</h4>
            <p>info@kraftmobility.in</p>
          </div>
        </div>

        <div class="info-item">
          <div class="info-icon">🌐</div>
          <div class="info-details">
            <h4>Website</h4>
            <p>kraftmobility.in</p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
    function setContactCode(code) {
        document.getElementById('contact_country_code').value = code;
    }
     document.addEventListener("DOMContentLoaded", function () {
        const oldCode = "{{ old('country_code', '+91') }}";
        const codeMap = {
            '+1': 'us',
            '+91': 'in',
            '+44': 'gb',
            '+49': 'de', // Assuming maybe needed or legacy
            '+61': 'au',
            '+971': 'ae'
        };
        const countryCode = codeMap[oldCode] || 'in';
        
        // Use the existing selectPhone to set UI
        if(typeof selectPhone === 'function') {
             selectPhone(countryCode, oldCode);
        }
        document.getElementById('contact_country_code').value = oldCode;
        
        const oldCountry = "{{ old('country') }}";
         if(oldCountry) {
             document.getElementById('country').value = oldCountry;
             // Could update flag if we had map
        }
    });
</script>
@endpush
