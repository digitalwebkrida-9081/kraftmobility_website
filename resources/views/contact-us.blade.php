@extends('layouts.app')

@section('title', 'Contact Us - Kraft Mobility')

@push('styles')
  <link rel="stylesheet" href="{{ asset('contact-us.css') }}" />
@endpush

@section('content')
  <section class="contact-section">
    <div class="contact-header" data-aos="fade-down">
      <h2>Start Your Journey, with us</h2>
      <p>Simplifying Transitions, Empowering New Beginnings</p>
    </div>

    <div class="contact-container">
      <form class="contact-form" data-aos="fade-right" action="{{ route('contact.store') }}" method="POST" id="contact-form">
        @csrf
        
        @if(session('success'))
            <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-family: 'Inter', sans-serif; font-size: 16px; font-weight: 500; text-align: center;">
                {{ session('success') }}
            </div>
        @endif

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
                @foreach(config('countries') as $country)
                <div class="dropdown-item" onclick="selectPhone('{{ $country['code'] }}', '{{ $country['dial'] }}'); setContactCode('{{ $country['dial'] }}')">
                  <img src="https://flagcdn.com/w40/{{ $country['code'] }}.png" class="flag-icon"> {{ $country['name'] }} ({{ $country['dial'] }})
                </div>
                @endforeach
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
                @foreach(config('countries') as $country)
                <div class="dropdown-item" onclick="selectCountry('{{ $country['code'] }}', '{{ addslashes($country['name']) }}')">
                  <img src="https://flagcdn.com/w40/{{ $country['code'] }}.png" class="flag-icon"> {{ $country['name'] }}
                </div>
                @endforeach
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

      <div class="contact-info-card" data-aos="fade-left">
        <h3>Get in touch with <span>us</span></h3>
        <p class="info-subtitle">You can also reach out to us at</p>

        <div class="info-item" data-aos="fade-up" data-aos-delay="100">
          <div class="info-icon">📍</div>
          <div class="info-details">
            <h4>Bangalore, India</h4>
            <p>Bangalore, India</p>
          </div>
        </div>

        <div class="info-item" data-aos="fade-up" data-aos-delay="100">
          <div class="info-icon">📞</div>
          <div class="info-details">
            <h4>Call Us On</h4>
            <p>+91 96320 06896</p>
          </div>
        </div>

        <div class="info-item" data-aos="fade-up" data-aos-delay="100">
          <div class="info-icon">✉️</div>
          <div class="info-details">
            <h4>Mail Us @</h4>
            <p>info@kraftmobility.in</p>
          </div>
        </div>

        <div class="info-item" data-aos="fade-up" data-aos-delay="100">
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
            @foreach(array_reverse(config('countries')) as $country)
            '{{ $country['dial'] }}': '{{ $country['code'] }}',
            @endforeach
            '+1': 'us',
            '+44': 'gb'
        };
        const countryCode = codeMap[oldCode] || 'in';
        
        // Use the existing selectPhone to set UI
        if(typeof selectPhone === 'function') {
             selectPhone(countryCode, oldCode);
        }
        document.getElementById('contact_country_code').value = oldCode;
        
        const countryNameMap = {
            @foreach(config('countries') as $country)
            "{!! strtolower(addslashes($country['name'])) !!}": "{{ $country['code'] }}",
            @endforeach
        };

        const countryInput = document.getElementById('country');
        const countryFlag = document.getElementById('selected-country-flag');

        if(countryInput && countryFlag) {
            countryInput.addEventListener('input', function() {
                const typedName = this.value.trim().toLowerCase();
                if(countryNameMap[typedName]) {
                    countryFlag.src = `https://flagcdn.com/w40/${countryNameMap[typedName]}.png`;
                }
            });

            const oldCountry = "{{ old('country') }}";
            if(oldCountry) {
                countryInput.value = oldCountry;
                const typedName = oldCountry.trim().toLowerCase();
                if(countryNameMap[typedName]) {
                    countryFlag.src = `https://flagcdn.com/w40/${countryNameMap[typedName]}.png`;
                }
            }
        }
    });
</script>
@endpush
