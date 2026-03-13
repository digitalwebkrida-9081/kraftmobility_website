@extends('layouts.app')

@section('title', 'Furniture Rental Service - Kraft Mobility')

@push('styles')
  <link rel="stylesheet" href="{{ asset('services/services.css') }}">
@endpush

@section('content')
  <section class="destination-service-hero">
    <img src="{{ asset('assets/images/furniture-bg.png') }}" alt="destination Background" class="hero-image" />

    <!-- <div class="hero-overlay"></div> -->

    <!-- <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
          <h1>ABOUT US</h1>
        </div> -->
  </section>

  <section class="service-intro">
    <div class="intro-container">
      <h1 class="intro-title">Furniture Rental Services</h1>

      <p class="intro-text">
        Our Furniture Rental Services support corporate clients and global
        mobility teams by providing flexible, cost-effective furnishing
        solutions for relocating employees. We help organizations ensure
        assignees are comfortably settled from day one, without long-term
        capital investment.
      </p>
    </div>
  </section>

  <section class="key-offerings">
    <div class="offerings-container">
      <h2 class="offerings-title">Key Offerings:</h2>

      <ul class="offerings-list">
        <li class="offerings-item">
          <span class="key-term">Short-term & long-term furniture rental:</span>
          <span class="description">
            Flexible rental options designed to support short-term
            assignments, long-term postings, and project-based relocations,
            helping HR teams manage costs and assignment durations
            effectively.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Fully furnished accommodation solutions:</span>
          <span class="description">
            End-to-end furnishing of apartments and houses, including
            essential furniture and appliances, ensuring assignees can move in
            immediately upon arrival.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Corporate-standard furniture packages:</span>
          <span class="description">
            Curated furniture packages aligned with corporate housing
            standards, employee grades, and mobility policies to ensure
            consistency and comfort across locations.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Delivery, installation & setup:</span>
          <span class="description">
            Coordinated delivery, installation, and setup of furniture at the
            destination residence, minimizing disruption and enabling
            assignees to focus on work from day one.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Maintenance, replacement & support:</span>
          <span class="description">
            Ongoing service support including maintenance, replacements, and
            issue resolution throughout the rental period, reducing
            administrative effort for HR and mobility teams.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Furniture removal & exit management:</span>
          <span class="description">
            Timely removal and handover of furniture at assignment completion
            or relocation end, ensuring smooth exit management and compliance
            with lease timelines.
          </span>
        </li>
      </ul>
    </div>
  </section>
@endsection