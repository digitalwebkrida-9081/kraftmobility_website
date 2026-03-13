@extends('layouts.app')

@section('title', 'Shipment Household Service - Kraft Mobility')

@push('styles')
<link rel="stylesheet" href="{{ asset('services/services.css') }}">
@endpush

@section('content')

    <section class="destination-service-hero">
      <img
        src="{{ asset('assets/images/shipment-bg.png') }}"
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
        <h1 class="intro-title">Shipment & Household Services</h1>
        <h3 class="intro-subheading">
          Safe, secure, and timely movement of your belongings.
        </h3>

        <p class="intro-text">
          We manage all aspects of your household goods and shipment needs,
          ensuring your items reach their destination safely and on time
        </p>
      </div>
    </section>

    <section class="key-offerings">
      <div class="offerings-container">
        <div class="offerings-title">Key Offerings:</div>

        <ul class="offerings-list">
          <li class="offerings-item">
            <span class="key-term">Household packing and unpacking:</span>
            <span class="description"
              >Careful packing and unpacking of belongings to ensure safety and
              convenience during your move.</span
            >
          </li>

          <li class="offerings-item">
            <span class="key-term">International shipping coordination:</span>
            <span class="description"
              >Managing shipping logistics for a timely and secure delivery of
              your goods.</span
            >
          </li>

          <li class="offerings-item">
            <span class="key-term">Customs clearance assistance:</span>
            <span class="description"
              >Handling all customs documentation to make the import/export
              process hassle-free.</span
            >
          </li>

          <li class="offerings-item">
            <span class="key-term">Fragile and high-value item handling:</span>
            <span class="description"
              >Special care for delicate or valuable items to prevent damage
              during transit.</span
            >
          </li>

          <li class="offerings-item">
            <span class="key-term">Storage solutions:</span>
            <span class="description"
              >Short-term or long-term storage options for your belongings until
              you’re ready to move them into your new home.</span
            >
          </li>
        </ul>
      </div>
    </section>

@endsection
