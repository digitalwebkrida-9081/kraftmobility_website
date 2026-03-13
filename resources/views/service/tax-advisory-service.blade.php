@extends('layouts.app')

@section('title', 'Tax Advisory Service - Kraft Mobility')

@push('styles')
<link rel="stylesheet" href="{{ asset('services/services.css') }}">
@endpush

@section('content')

    <section class="destination-service-hero">
      <img
        src="{{ asset('assets/images/tax-advisory-bg.png') }}"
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
        <h1 class="intro-title">
          Expert advice for smooth financial transitions
        </h1>

        <p class="intro-text">
          Our Tax Advisory Services help individuals and corporates navigate
          international tax regulations, ensuring compliance and optimized
          financial planning during relocation.
        </p>
      </div>
    </section>

    <section class="key-offerings">
      <div class="offerings-container">
        <h2 class="offerings-title">Key Offerings:</h2>

        <ul class="offerings-list">
          <li class="offerings-item">
            <span class="key-term">Cross-border tax planning:</span>
            <span class="description">
              Guidance to minimize tax liabilities and optimize financial
              planning across countries.
            </span>
          </li>

          <li class="offerings-item">
            <span class="key-term">Expatriate tax compliance:</span>
            <span class="description">
              Ensuring expatriates meet all tax filing requirements in their new
              country.
            </span>
          </li>

          <li class="offerings-item">
            <span class="key-term"
              >Corporate tax advisory for relocating employees:</span
            >
            <span class="description">
              Advisory services to help companies manage tax obligations for
              relocated staff.
            </span>
          </li>

          <li class="offerings-item">
            <span class="key-term">Income and property tax guidance:</span>
            <span class="description">
              Expert advice on managing personal income and property taxes in a
              new country.
            </span>
          </li>

          <li class="offerings-item">
            <span class="key-term">Retirement and investment planning:</span>
            <span class="description">
              Support in planning investments and retirement finances
              efficiently during global relocation.
            </span>
          </li>
        </ul>
      </div>
    </section>

@endsection
