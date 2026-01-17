<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @if(isset($meta_title))
    <title>{{ $meta_title }}</title>
    @else
    <title>{{ config('app.name', 'Triumfo Inc.') }}</title>
    @endif
    
    @if(isset($meta_description))
    <meta name="description" content="{{ $meta_description }}">
    @endif
    
    @if(isset($meta_keywords))
    <meta name="keywords" content="{{ $meta_keywords }}">
    @endif
    
    <link rel="manifest" href="/manifest.json" />
    
    <!-- Performance optimizations - Preconnect to external domains -->
    <link rel="preconnect" href="{{ config('app.url') }}" crossorigin="anonymous" />
    <link rel="dns-prefetch" href="{{ config('app.url') }}" />
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin="anonymous" />
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net" />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin="anonymous" />
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com" />
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous" />
    <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin="anonymous" />
    <link rel="dns-prefetch" href="https://www.googletagmanager.com" />
    
    <!-- Critical CSS - Load Bootstrap first -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous" rel="stylesheet" />
    
    <!-- External CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.19/build/css/intlTelInput.min.css" />
    
    <!-- Fonts - Optimized loading -->
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@100..900&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
    
    <!-- Lite YouTube CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lite-youtube-embed/0.3.3/lite-yt-embed.min.css" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/globals.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/home.css') }}" />
    @stack('styles')
    
    <!-- Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Triumfo Inc.",
      "url": "{{ config('app.url') }}",
      "logo": "{{ config('app.url') }}/web/images/logo.webp",
      "description": "Triumfo Inc. is a leading trade show exhibit booth design and rental company in the USA. We offer custom and rental exhibition booth services across major cities including Las Vegas, Chicago, Orlando, Anaheim, San Diego, Los Angeles, Atlanta, and New York.",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ env('COMPANY_STREET_ADDRESS') }}",
        "addressLocality": "{{ env('COMPANY_CITY') }}",
        "addressRegion": "{{ env('COMPANY_STATE') }}",
        "postalCode": "{{ env('COMPANY_POSTAL_CODE') }}",
        "addressCountry": "{{ env('COMPANY_COUNTRY') }}"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "{{ env('COMPANY_PHONE') }}",
        "email": "{{ env('MAIL_FROM_ADDRESS') }}",
        "contactType": "Customer Service",
        "areaServed": "US"
      },
      "sameAs": [
        "https://www.facebook.com/triumfoinc",
        "https://x.com/triumfoinc",
        "https://www.youtube.com/channel/UCJyqDSj6grpkbWbnGYWciNw",
        "https://www.linkedin.com/company/triumfoinc"
      ],
      "foundingDate": "1999"
    }
    </script>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript>
        <iframe 
            src="https://www.googletagmanager.com/ns.html?id=GTM-56H86N7"
            height="0" 
            width="0" 
            style="display:none;visibility:hidden">
        </iframe>
    </noscript>
    
    @include('frontend.components.header')
    @include('frontend.components.navigation')
    
    @yield('content')
    
    @include('frontend.components.footer')
    
    <!-- Critical JavaScript - Load jQuery and Bootstrap first -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Google Tag Manager Script -->
    <script>
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-56H86N7');
    </script>
    
    <!-- Non-critical JavaScript - Load after page becomes interactive -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lite-youtube-embed/0.3.3/lite-yt-embed.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    
    <!-- Intl-Tel-Input JS and utils -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.19/build/js/intlTelInput.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.19/build/js/utils.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
    $(document).ready(function() {
        function setDropdownAttributes() {
            if ($(window).width() <= 768) {
                $('#navDropdown').attr('data-toggle', 'dropdown');
                $('#navDropdown').attr('role', 'button');
                $('#navDropdown').attr('aria-expanded', 'false');
            } else {
                $('#navDropdown').removeAttr('data-toggle');
                $('#navDropdown').removeAttr('role');
                $('#navDropdown').removeAttr('aria-expanded');
            }
        }
        setDropdownAttributes();
        $(window).resize(function() { setDropdownAttributes(); });
    });
    </script>
    
    @stack('scripts')
</body>
</html>

