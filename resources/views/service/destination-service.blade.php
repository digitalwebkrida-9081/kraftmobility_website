@extends('layouts.app')

@section('title', 'Destination Service - Kraft Mobility')

@push('styles')
<link rel="stylesheet" href="{{ asset('services/services.css') }}">
@endpush

@section('content')

    <section class="destination-service-hero">
      <img
        src="{{ asset('assets/images/destination-bg.png') }}"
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
        <h1 class="intro-title">Destination Service</h1>

        <p class="intro-text">
          Kraft Mobility ensures a smooth transition to the relocating country
          with tailored services for employees and their families. From preview
          trips to home search and settling-in support, we plan every detail
          with care. Our approach is personalized, thoughtful, and focused on
          the unique needs of each family. We make international relocation
          comfortable, seamless, and stress-free.
        </p>
      </div>
    </section>

    <section class="destination-details">
      <div class="details-container">
        <div class="detail-row" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img
              src="{{ asset('assets/images/destination-1.jpg') }}"
              alt="Orientation Program"
            />
          </div>
          <div class="detail-content">
            <h2>Orientation program</h2>
            <p>
              Our relocation consultants create a detailed itinerary tailored to
              the priorities of employees and their families. The plan covers
              all key aspects, including sample housing visits, schooling
              options, recreational activities, shopping, and healthcare. Every
              detail is carefully considered to provide a comprehensive overview
              of the new location. This ensures a smooth, informed, and
              confident transition for the relocating family.
            </p>
          </div>
        </div>

        <div class="detail-row reverse-layout" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img src="{{ asset('assets/images/destination-2.jpg') }}" alt="Home Search" />
          </div>
          <div class="detail-content">
            <h2>Home Search</h2>
            <p>
              Our aim is to find the perfect home for each relocating family
              based on their needs and preferences. With deep local knowledge
              and a strong partner network, we leave no stone unturned in the
              search for the ideal property. From the initial consultation and
              property shortlisting to lease negotiations and preparing the home
              for arrival, every step is managed with precision. We ensure a
              seamless, stress-free experience that helps families settle in
              comfortably.
            </p>
          </div>
        </div>

        <div class="detail-row" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img src="{{ asset('assets/images/destination-3.jpg') }}" alt="School Search" />
          </div>
          <div class="detail-content">
            <h2>School Search</h2>
            <p>
              We provide detailed information and research on both local and
              international schools to support relocating families. Our team
              shares comprehensive listings that include curriculum options,
              facilities, locations, admission procedures, and fee structures.
              This ensures employees have all the information they need to make
              informed decisions. We simplify the school search process, helping
              families find the right educational fit with ease.
            </p>
          </div>
        </div>

        <div class="detail-row reverse-layout" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img src="{{ asset('assets/images/destination-4.jpg') }}" alt="Settling-in" />
          </div>
          <div class="detail-content">
            <h2>Settling-in</h2>
            <p>
              We offer a range of settling-in services, including assistance
              with opening bank accounts, setting up internet and mobile
              connections, and arranging utilities. Our support ensures that
              every essential task is handled smoothly and efficiently. By
              managing these details, we make the relocation experience seamless
              and stress-free. Families can focus on settling into their new
              environment with confidence and ease.
            </p>
          </div>
        </div>

        <div class="detail-row" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img
              src="{{ asset('assets/images/destination-5.jpg') }}"
              alt="Departure Support"
            />
          </div>
          <div class="detail-content">
            <h2>Departure Support</h2>
            <p>
              Our departure support program ensures that moving out from the
              current home is smooth and stress-free. We assist with
              disconnecting utilities, closing bank accounts, coordinating
              repairs, and managing the return of security deposits. Every step
              is handled efficiently to minimize hassle and ensure a seamless
              transition. Families can focus on their next destination with
              peace of mind.
            </p>
          </div>
        </div>

        <div class="detail-row reverse-layout" data-aos="fade-up">
          <div class="detail-image" data-aos="fade-right">
            <img
              src="{{ asset('assets/images/destination-6.jpg') }}"
              alt="Tenancy Management"
            />
          </div>
          <div class="detail-content">
            <h2>Tenancy management</h2>
            <p>
              Our comprehensive tenancy management services ensure a smooth and
              hassle-free stay for expatriates and their families. With a single
              point of contact, expats don’t need to coordinate with multiple
              service providers. From plumbing and electrical issues to
              internet, gas, mobile, or any other household concern, our team
              handles everything efficiently. We make living abroad convenient,
              comfortable, and worry-free.
            </p>
          </div>
        </div>
      </div>
    </section>

@endsection
