@extends('layouts.app')

@section('title', 'Immigration Service - Kraft Mobility')

@push('styles')
<link rel="stylesheet" href="{{ asset('services/services.css') }}">
@endpush

@section('content')

    <section class="destination-service-hero">
      <img
        src="{{ asset('assets/images/immigration-bg.png') }}"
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
        <h1 class="intro-title">Immigration</h1>

        <p class="intro-text">
          We simplify the complex legal procedures and documentation required
          for international relocation, including securing family visas and
          managing cross-border paperwork. Our team ensures every detail is
          handled with precision and care. By managing administrative tasks
          end-to-end, we remove the stress from the relocation process. We make
          global transitions smoother, faster, and more reliable.
        </p>
      </div>
    </section>

    <section class="destination-details">
      <div class="details-container">
        <div class="detail-row" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img
              src="{{ asset('assets/images/immigration-1.jpg') }}"
              alt="Orientation Program"
            />
          </div>
          <div class="detail-content">
            <h2>Visas</h2>
            <p>
              We provide comprehensive immigration support across the entire
              employee mobility lifecycle. Our team ensures accurate
              documentation, meticulous review of each application, and timely
              submission to avoid delays. With deep knowledge of local
              regulations, we maintain full compliance at every step. We
              streamline the process so employees can relocate with confidence
              and ease.
            </p>
          </div>
        </div>

        <div class="detail-row reverse-layout" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img src="{{ asset('assets/images/immigration-2.jpg') }}" alt="Home Search" />
          </div>
          <div class="detail-content">
            <h2>Residential Permit</h2>
            <p>
              We apply for and secure residence permits worldwide with
              efficiency and minimal hassle for employees and their relocating
              families. By adhering to all local compliance requirements, we
              ensure a smooth and stress-free experience. Our team manages the
              entire process end-to-end, reducing complexities and saving
              valuable time.
            </p>
          </div>
        </div>

        <div class="detail-row" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img src="{{ asset('assets/images/immigration-3.jpg') }}" alt="School Search" />
          </div>
          <div class="detail-content">
            <h2>OCI card for India</h2>
            <p>
              We support Persons of Indian Origin in applying for and securing
              their OCI cards with a smooth, hassle-free experience. With deep
              expertise in the required documentation and procedures, we ensure
              accuracy and efficiency at every step. Our team assists with OCI
              applications both in the home country and in India.
            </p>
          </div>
        </div>
      </div>
    </section>

@endsection
