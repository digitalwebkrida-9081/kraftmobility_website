@extends('layouts.app')

@section('title', 'Corporate Housing Service - Kraft Mobility')

@push('styles')
  <link rel="stylesheet" href="{{ asset('services/services.css') }}">
@endpush

@section('content')
  <section class="destination-service-hero">
    <img src="{{ asset('assets/images/corporate-housing-bg.png') }}" alt="destination Background" class="hero-image" />

    <!-- <div class="hero-overlay"></div> -->

    <!-- <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
          <h1>ABOUT US</h1>
        </div> -->
  </section>

  <section class="service-intro">
    <div class="intro-container">
      <h1 class="intro-title">Corporate Housing Services</h1>

      <p class="intro-text">
        Our Corporate Housing Services provide flexible and customized
        accommodation solutions for relocating employees and their families.
        Designed to support global mobility programs, we ensure assignees are
        placed in comfortable, compliant, and well-located housing that aligns
        with corporate budgets and assignment requirements.
      </p>
    </div>
  </section>

  <section class="key-offerings">
    <div class="offerings-container">
      <h2 class="offerings-title">Key Offerings:</h2>

      <ul class="offerings-list">
        <li class="offerings-item">
          <span class="key-term">Short-term & long-term housing solutions:</span>
          <span class="description">
            Flexible accommodation options tailored for short-term projects,
            long-term assignments, and extended stays, supporting varying
            assignment durations and business needs.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Fully furnished apartments & serviced residences:</span>
          <span class="description">
            Access to fully furnished apartments and serviced residences
            equipped with essential amenities, allowing assignees to move in
            immediately without setup delays.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Extended-stay hotel arrangements:</span>
          <span class="description">
            Coordinated extended-stay hotel solutions for temporary housing
            needs, ensuring comfort, convenience, and proximity to business
            locations.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Customized housing based on employee needs:</span>
          <span class="description">
            Personalized accommodation selection based on family size,
            lifestyle preferences, location requirements, and corporate
            housing policies.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Budget-aligned housing management:</span>
          <span class="description">
            Housing solutions structured to align with corporate cost controls
            while maintaining quality standards and employee comfort.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">End-to-end housing coordination:</span>
          <span class="description">
            Complete management from property sourcing and booking to move-in
            support and transition handling, ensuring a smooth and stress-free
            settling-in experience.
          </span>
        </li>
      </ul>
    </div>
  </section>
@endsection