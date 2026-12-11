<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="qVqR95PQS4vYas1OTAtpeKd1T9BDi8sTIjFfiVmb">
    <meta name="google-site-verification" content="OfkCWMl30U-Fxh_-nEXxaixT7QDW9q7phNS8E1i4sR0" />
    <meta name="keywords" content="software development company India, web development, mobile app development, IT solutions, Dhronix Bharat Technologies">
    <meta name="keywords" content="Dhronix,software company, Bharat Technologies">

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Dhronix Tech – IT Software & Digital Solutions Company">
    <meta property="og:description" content="Dhronix Tech offers advanced IT software solutions including Nidhi Software, NBFC Software, ERP Accounting, and eCommerce development services.">
    <meta property="og:url" content="https://www.dhronixtech.in/">
    <meta property="og:site_name" content="Dhronix Tech">

    <!-- Replace with your actual image URL -->
    <meta property="og:image" content="https://dhronixtech.in/public/assets/logo.jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Dhronix Tech IT Solutions">

    <meta property="og:locale" content="en_IN">

    <link rel="canonical" href="https://www.dhronixtech.in/" />
    <title>@yield('title','Default')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('public/assets/favicon.png') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800;900&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="{{ asset('public/assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/about.css') }}">
    <link rel="canonical" href="https://www.dhronixtech.in/" />
</head>
<script type="application/ld+json">
{
  "{{ '@context' }}": "https://schema.org",
  "@type": "Organization",
  "name": "Dhronix Bharat Technologies",
  "url": "https://www.dhronixtech.in/",
  "logo": "https://www.dhronixtech.in/logo.png",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91-8628914999",
    "contactType": "customer support",
    "areaServed": "IN",
    "availableLanguage": ["English", "Hindi"]
  }
}
</script>

<body>
    <!-- Custom Cursor -->
    <div class="cursor-dot" data-cursor-dot></div>
    <div class="cursor-outline" data-cursor-outline></div>

    <!-- Preloader with Dhronix DBT Logo -->
    <div id="preloader">
        <div class="loader-logo-container">
            <img src="{{ asset('public/assets/logo.png') }}" alt="DBT Logo Loader" class="loader-logo">
        </div>
        <div class="loader-pulse"></div>
    </div>

    <div class="news-ticker" role="region" aria-label="Company updates">
        <span class="news-ticker-label"><i class="fas fa-bullhorn" aria-hidden="true"></i> NEWS</span>
        <div class="news-ticker-track">
            <span>Build smarter with secure software, fintech and digital solutions from Dhronix Bharat Technologies.</span>
            <span aria-hidden="true">Build smarter with secure software, fintech and digital solutions from Dhronix Bharat Technologies.</span>
        </div>
    </div>

    @include('layouts.header')
    @yield('content')
    @include('layouts.footer')

    <nav class="sticky-contact" aria-label="Quick contact">
        <a class="sticky-contact-link sticky-contact-phone" href="tel:1234567890" aria-label="Call 1234567890">
            <i class="fas fa-phone-alt" aria-hidden="true"></i>
            <span>1234567890</span>
        </a>
        <a class="sticky-contact-link sticky-contact-email"
            href="mailto:info.dhronixbharattechnologies@gmail.com"
            aria-label="Email info.dhronixtech@gmail.com">
            <i class="fas fa-envelope" aria-hidden="true"></i>
            <span>info.dhronixtech@gmail.com</span>
        </a>
        <a class="sticky-contact-link sticky-contact-whatsapp" href="https://wa.me/1234567890"
            target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
            <span>WhatsApp</span>
        </a>
        <a class="sticky-contact-link sticky-contact-location"
            href="https://maps.google.com/?q=Dhronix+Bharat+Technologies,+India"
            target="_blank" rel="noopener noreferrer" aria-label="Find Dhronix Bharat Technologies on Google Maps">
            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
            <span>Location</span>
        </a>
    </nav>

    <button class="home-back-to-top" type="button" data-back-to-top aria-label="Back to top">
        <i class="fas fa-arrow-up" aria-hidden="true"></i>
    </button>



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {

            $('.services-carousel').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                arrows: false,
                dots: true,
                autoplay: true,
                autoplaySpeed: 3000,
                infinite: true,
                responsive: [{
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });

            $('.testimonial-carousel').slick({
                slidesToShow: 2,
                slidesToScroll: 1,
                arrows: false,
                dots: true,
                autoplay: true,
                autoplaySpeed: 4200,
                infinite: true,
                speed: 700,
                cssEase: 'cubic-bezier(0.22, 1, 0.36, 1)',
                responsive: [{
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 1,
                            dots: true
                        }
                    }
                ]
            });

        });
    </script>

    <script src="{{ asset('public/assets/js/script.js') }}"></script>
    <script src="{{ asset('public/assets/js/carousel.js') }}"></script>
    <script>
        document.querySelectorAll('.service-feature-explorer').forEach((explorer) => {
            const items = explorer.querySelectorAll('.service-feature-item');
            const preview = explorer.querySelector('.service-feature-visual');
            const previewImage = preview.querySelector('img');
            const previewTitle = preview.querySelector('[data-feature-preview-title]');
            const previewDescription = preview.querySelector('[data-feature-preview-description]');
            let previewUpdateTimer;

            const activateFeature = (item) => {
                items.forEach((feature) => {
                    const isActive = feature === item;
                    feature.classList.toggle('is-active', isActive);
                    feature.setAttribute('aria-expanded', String(isActive));
                });

                preview.classList.add('is-changing');
                window.clearTimeout(previewUpdateTimer);
                previewUpdateTimer = window.setTimeout(() => {
                    if (item.dataset.featureImage) {
                        previewImage.src = item.dataset.featureImage;
                        previewImage.alt = item.dataset.featureImageAlt || item.querySelector('h4').textContent;
                    }
                    previewTitle.textContent = item.querySelector('h4').textContent;
                    previewDescription.textContent = item.querySelector('p').textContent;
                    preview.classList.remove('is-changing');
                }, 140);
            };

            items.forEach((item) => {
                item.setAttribute('aria-expanded', 'false');
                item.addEventListener('click', () => activateFeature(item));
                item.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        activateFeature(item);
                    }
                });

            });

            if (items.length) activateFeature(items[0]);
        });
    </script>
</body>

</html>
