<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Kraft Mobility')</title>

  <!-- Favicons -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon_io/favicon.svg') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}" />
  <link rel="stylesheet" href="{{ asset('index.css') }}" />
  <link rel="stylesheet" href="{{ asset('services/services.css') }}" />

  <!-- AOS CSS for scroll animations (deferred loading for page speed) -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" media="print" onload="this.media='all'" />
  <noscript>
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
  </noscript>

  @stack('styles')
</head>

<body class="fade-in-body">
  <header class="main-header">
    <div class="header-container">
      <a href="{{ route('home') }}">
        <div class="logo-wrapper">
          <img src="{{ asset('assets/images/logo.svg') }}" alt="Logo" class="logo-image" />
        </div>
      </a>

      <nav class="nav-menu">
        <a href="{{ route('home') }}" class="nav-link">Home</a>
        <a href="{{ route('about') }}" class="nav-link">About Us</a>

        <div class="nav-item-dropdown location-dropdown">
          <a href="#" class="nav-link">Location</a>
          <img class="dropdown-arrow" src="{{ asset('assets/images/dropdown-header-icon.svg') }}" alt="arrow" />

          <div class="mega-menu">
            <div class="mega-menu-grid">
              <a href="{{ route('locations.mumbai') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/home-mumbai-location.png') }}" alt="Mumbai" />
                </div>
                <span>Mumbai</span>
              </a>

              <a href="{{ route('locations.bengaluru') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/bengluru-home-location.png') }}" alt="Bengaluru" />
                </div>
                <span>Bengaluru</span>
              </a>

              <a href="{{ route('locations.pune') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/pune-home-location.png') }}" alt="Pune" />
                </div>
                <span>Pune</span>
              </a>

              <a href="{{ route('locations.chennai') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/chennai-home-location.png') }}" alt="Chennai" />
                </div>
                <span>Chennai</span>
              </a>

              <a href="{{ route('locations.hydrabad') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/hydrabad-home-location.png') }}" alt="Hyderabad" />
                </div>
                <span>Hyderabad</span>
              </a>

              <a href="{{ route('locations.delhi') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/delhi-home-location.png') }}" alt="Delhi" />
                </div>
                <span>Delhi</span>
              </a>

              <a href="{{ route('locations.ahmedabad') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/ahmedabad-home-location.png') }}" alt="Ahmedabad" />
                </div>
                <span>Ahmedabad</span>
              </a>

              <a href="{{ route('locations.kolakata') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/kolakata-home-location.png') }}" alt="Kolkata" />
                </div>
                <span>Kolkata</span>
              </a>

              <a href="{{ route('locations.guwahati') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/guwahati-location-icon.png') }}" alt="Guwahati" />
                </div>
                <span>Guwahati</span>
              </a>

            </div>
          </div>
        </div>

        <div class="nav-item-dropdown services-dropdown">
          <a href="#" class="nav-link">Services</a>
          <img class="dropdown-arrow" src="{{ asset('assets/images/dropdown-header-icon.svg') }}" alt="arrow" />

          <div class="mega-menu">
            <div class="mega-menu-grid">
              <a href="{{ route('services.destination') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/destination-service-icon.png') }}" alt="Destination" />
                </div>
                <span>Destination Service</span>
              </a>

              <a href="{{ route('services.immigration') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/immigration-service-icon.png') }}" alt="Immigration" />
                </div>
                <span>Immigration Service</span>
              </a>

              <a href="{{ route('services.shipment_household') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/shipment-household-service-icon.png') }}" alt="Shipment" />
                </div>
                <span>Shipment & Household</span>
              </a>

              <a href="{{ route('services.tax_advisory') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/tax-advisory-icon.png') }}" alt="Tax" />
                </div>
                <span>Tax Advisory Service</span>
              </a>

              <a href="{{ route('services.furniture_rental') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/furniture-service-icon.png') }}" alt="Furniture" />
                </div>
                <span>Furniture Rental</span>
              </a>

              <a href="{{ route('services.car_rental') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/car-rental-service-icon.png') }}" alt="Car" />
                </div>
                <span>Car Rental Service</span>
              </a>

              <a href="{{ route('services.corporate_housing') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/corporate-housing-service-icon.png') }}" alt="Housing" />
                </div>
                <span>Corporate Housing</span>
              </a>

              <a href="{{ route('services.pr_service') }}" class="service-box">
                <div class="icon-wrapper">
                  <img src="{{ asset('assets/images/PR-service-icon.png') }}" alt="permanent residency" />
                </div>
                <span>PR Service</span>
              </a>
            </div>
          </div>
        </div>
        <!-- <a href="blog.html" class="nav-link">Blogs</a> -->
        <a href="{{ route('contact') }}" class="nav-link">Contact Us</a>
      </nav>

      <div class="auth-section">
        <a href="https://kraftmobility.relocationonline.com/users/sign_in" class="btn-login">Log In</a>
      </div>

      <div class="mobile-toggle">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </header>

  <main>
    @yield('content')
  </main>

  <footer class="main-footer">
    <div class="footer-container">
      <div class="footer-grid">
        <!-- Column 1: Brand Info -->
        <div class="footer-column brand-info">
          <div class="footer-logo-wrapper">
            <img src="{{ asset('assets/images/logo.svg') }}" alt="Logo" class="logo-image" />
          </div>
          <div class="footer-text">
            <h3>Relocation is an emotional journey</h3>
            <p>“Finding a sense of belonging in unfamiliar surroundings”</p>
          </div>
          <div class="social-links">
            <a href="https://www.facebook.com/people/Kraft-Mobility/61583310869078/" target="_blank"
              class="social-icon facebook" aria-label="Facebook">
              <img src="{{ asset('assets/images/facebook-icon.png') }}" alt="Facebook Icon" />
            </a>
            <a href="https://www.instagram.com/kraftmobility.in/" target="_blank" class="social-icon instagram"
              aria-label="Instagram">
              <img src="{{ asset('assets/images/instagram-icon.png') }}" alt="Instagram Icon" />
            </a>
            <a href="https://www.linkedin.com/company/kraft-mobility-private-limited/" target="_blank"
              class="social-icon linkedin" aria-label="LinkedIn">
              <img src="{{ asset('assets/images/linkedin-icon.png') }}" alt="LinkedIn Icon" />
            </a>
            <a href="https://x.com/KraftMobility" target="_blank" class="social-icon twitter" aria-label="Twitter">
              <img src="{{ asset('assets/images/twitter-icon.png') }}" alt="Twitter Icon" />
            </a>
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="footer-column">
          <h4>Company</h4>
          <ul class="footer-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
          </ul>
        </div>

        <!-- Column 3: Services -->
        <div class="footer-column">
          <h4>Our Services</h4>
          <ul class="footer-links">
            <li><a href="{{ route('services.destination') }}">Destination Service</a></li>
            <li><a href="{{ route('services.immigration') }}">Immigration Service</a></li>
            <li><a href="{{ route('services.shipment_household') }}">Shipment & Household</a></li>
            <li><a href="{{ route('services.tax_advisory') }}">Tax Advisory Service</a></li>
            <li><a href="{{ route('services.furniture_rental') }}">Furniture Rental</a></li>
            <li><a href="{{ route('services.car_rental') }}">Car Rental Service</a></li>
            <li><a href="{{ route('services.corporate_housing') }}">Corporate Housing</a></li>
            <li><a href="{{ route('services.pr_service') }}">PR Service</a></li>
          </ul>
        </div>

        <!-- Column 4: Locations -->
        <div class="footer-column">
          <h4>Our Locations</h4>
          <ul class="footer-links">
            <li><a href="{{ route('locations.mumbai') }}">Mumbai</a></li>
            <li><a href="{{ route('locations.bengaluru') }}">Bengaluru</a></li>
            <li><a href="{{ route('locations.pune') }}">Pune</a></li>
            <li><a href="{{ route('locations.chennai') }}">Chennai</a></li>
            <li><a href="{{ route('locations.hydrabad') }}">Hyderabad</a></li>
            <li><a href="{{ route('locations.delhi') }}">Delhi</a></li>
            <li><a href="{{ route('locations.ahmedabad') }}">Ahmedabad</a></li>
            <li><a href="{{ route('locations.kolakata') }}">Kolkata</a></li>
            <li><a href="{{ route('locations.guwahati') }}">Guwahati</a></li>
          </ul>
        </div>

        <!-- Column 5: Legal -->
        <div class="footer-column">
          <h4>Legal</h4>
          <ul class="footer-links">
            <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
            <li><a href="{{ route('terms') }}">Terms & Conditions</a></li>
            <li><a href="{{ route('disclaimer') }}">Website Disclaimer</a></li>
            <li><a href="{{ route('cookie_policy') }}">Cookie Policy</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-bottom-container">
        <p class="copyright">
          Copyright © {{ date('Y') }} kraftmobility - All Rights Reserved.
        </p>
      </div>
    </div>
  </footer>

  <script src="{{ asset('assets/js/script.js') }}"></script>

  <!-- AOS JS and Initialization (Deferred to prevent parsing blocks) -->
  <!-- Because we want to init it within a script tag safely without a separate file, we listen for DOMContentLoaded. -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      // We set a small timeout to let the browser parse the async loaded AOS script
      // However since AOS is 'defer', we can wait for 'load' event instead
      window.addEventListener('load', function () {
        if (typeof AOS !== 'undefined') {
          AOS.init({
            duration: 800,           // Animation duration
            easing: 'ease-out-cubic',// Smooth easing
            once: true,              // Run animation only once
            offset: 50               // Offset (in px) trigger point
          });
        }
      });
    });
  </script>

  <!-- ============================================== -->
  <!-- PRE-BUILT AI CHATBOT WIDGET (BOTPRESS - FREE)  -->
  <!-- ============================================== -->
  <!-- Botpress is completely free for up to 1,000 incoming messages/month and allows you to build custom AI agents. -->
  <!-- <script src="https://cdn.botpress.cloud/webchat/v1/inject.js"></script> -->
  <script src="https://cdn.botpress.cloud/webchat/v3.6/inject.js"></script>
  <script src="https://files.bpcontent.cloud/2026/03/14/05/20260314051336-1LK6D12S.js" defer></script>
  <script>
    // To activate this chatbot:
    // 1. Go to https://botpress.com/ and sign up for free.
    // 2. Create a new Bot and "Train" it with your website URL (www.kraftmobility.in).
    // 3. Go to the "Integrations" tab -> "Webchat" -> "Pre-configured wrapper".
    // 4. Copy your `clientId` and place it below to replace 'YOUR_BOTPRESS_CLIENT_ID'
    
    // window.botpressWebChat.init({
    //     "composerPlaceholder": "Ask me anything...",
    //     "botConversationDescription": "Kraft Mobility AI Assistant",
    //     "botId": "YOUR_BOTPRESS_CLIENT_ID",
    //     "hostUrl": "https://cdn.botpress.cloud/webchat/v1",
    //     "messagingUrl": "https://messaging.botpress.cloud",
    //     "clientId": "YOUR_BOTPRESS_CLIENT_ID",
    //     "webhookId": "YOUR_BOTPRESS_WEBHOOK_ID",
    //     "lazySocket": true,
    //     "themeName": "prism",
    //     "botName": "Kraft Mobility Assistant",
    //     "stylesheet": "https://webchat-styler-css.botpress.app/prod/code/e760c382-b7ce-4bb5-a359-247656cc3fd4/v13210/style.css",
    //     "frontendVersion": "v1",
    //     "theme": "prism",
    //     "themeColor": "#2563eb"
    // });
  </script>

  @stack('scripts')
</body>

</html>