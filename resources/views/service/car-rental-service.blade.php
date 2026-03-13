@extends('layouts.app')

@section('title', 'Car Rental Service - Kraft Mobility')

@push('styles')
  <link rel="stylesheet" href="{{ asset('services/services.css') }}">
@endpush

@section('content')
  <section class="destination-service-hero">
    <img src="{{ asset('assets/images/car-rental-bg.png') }}" alt="destination Background" class="hero-image" />

    <!-- <div class="hero-overlay"></div> -->

    <!-- <div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">
            <h1>ABOUT US</h1>
          </div> -->
  </section>

  <section class="service-intro">
    <div class="intro-container">
      <h1 class="intro-title">Car Rental Services</h1>

      <p class="intro-text">
        Our Car Rental Services support corporate clients and global mobility
        teams by providing convenient and compliant transportation solutions
        for relocating employees. We ensure assignees have immediate access to
        reliable mobility, enabling a smooth transition and continuity of
        work.
      </p>
    </div>
  </section>

  <section class="key-offerings">
    <div class="offerings-container">
      <h2 class="offerings-title">Key Offerings:</h2>

      <ul class="offerings-list">
        <li class="offerings-item">
          <span class="key-term">Short-term & long-term car rental:</span>
          <span class="description">
            Flexible rental options designed to support short-term
            assignments, long-term postings, and project-based relocations,
            aligned with corporate mobility policies.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Corporate leasing solutions:</span>
          <span class="description">
            Cost-effective leasing arrangements for organizations requiring
            vehicles for extended employee assignments, business travel, or
            executive mobility needs.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Delivery & vehicle handover coordination:</span>
          <span class="description">
            Seamless coordination for vehicle delivery, handover, and return
            at designated locations, ensuring minimal disruption to employee
            schedules.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Insurance & compliance management:</span>
          <span class="description">
            Assistance with vehicle insurance coverage, registration, and
            compliance with local transport regulations, reducing risk for
            employers and assignees.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">Maintenance & roadside support:</span>
          <span class="description">
            Ongoing maintenance coordination and roadside assistance
            throughout the rental period, ensuring employee safety and
            uninterrupted mobility.
          </span>
        </li>

        <li class="offerings-item">
          <span class="key-term">End-of-assignment vehicle return:</span>
          <span class="description">
            Managed vehicle returns and closure at the end of the assignment
            or relocation period, supporting smooth exit management and
            administrative efficiency.
          </span>
        </li>
      </ul>
    </div>
  </section>
@endsection