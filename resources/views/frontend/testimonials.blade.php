@extends('layouts.frontend')

@section('content')
<section>
    <div class="testimonial-banner">
        <div class="container">
            <h1 class="main-title text-white">Testimonials</h1>
            <div class="breadcrumb">
                <ul>
                    <li>
                        <a href="{{ url('/') }}">
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <span>Testimonials</span>
                    </li>
                </ul>
            </div>
            <a class="get-quote" href="{{ url('/get-booth-quotation') }}">Get Free Quote</a>
        </div>
    </div>
</section>
<section>
    <div class="video-tabs">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 mb-4">
                    <div style="position: relative; width: 100%; padding-top: 42.86%;">
                        <iframe
                            class="border p-2 rounded"
                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
                            src="https://www.youtube.com/embed/osf1o6szw5Q"
                            title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="ratio ratio-1x1">
                        <iframe
                            class="border p-2 rounded"
                            width="100%"
                            height="414"
                            src="https://www.youtube.com/embed/sOuKNnrLzb0"
                            title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="ratio ratio-1x1">
                        <iframe
                            class="border p-2 rounded"
                            width="100%"
                            height="414"
                            src="https://www.youtube.com/embed/U28Z9Kr90uE"
                            title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="ratio ratio-1x1">
                        <iframe
                            class="border p-2 rounded"
                            width="100%"
                            height="414"
                            src="https://www.youtube.com/embed/fTs64_NWdUw"
                            title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="our-clients">
        <div class="container">
            <h3 class="main-title text-center text-white">
                Our Clients Reviews
            </h3>
            <div class="swiper mySwipertestimonial">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testi-item">
                            <img src="{{ url('/api/images/web/vidya-herbe-logo.webp') }}" alt="" loading="lazy" />
                            <div class="author-part">
                                <a class="name" href="#">Arnaud ANANDANE</a>
                                <span class="designation">C.O.O</span>
                            </div>
                            <p>
                                We would like to express our thanks for all the stall
                                construction services you have provided for SSW 2019. There
                                are a few things that we would like to bring to your attention
                                about the service and for any possible future cooperation with
                                <strong>Triumfo INC.</strong>
                            </p>
                            <ol>
                                <li>1. Design was good.</li>
                                <li>2. Prompt in setting up the booth.</li>
                                <li>
                                    3. Good communication &amp; coordination with our team in
                                    realizing the concept.
                                </li>
                            </ol>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testi-item">
                            <img src="{{ url('/api/images/web/Netgear-Logo.webp') }}" alt="" loading="lazy" />
                            <div class="author-part">
                                <a class="name" href="#">Adam Brightwel</a>
                                <span class="designation">Project Manager</span>
                            </div>
                            <p>
                                I recently worked with Triumfo Inc. to manufacture a bespoke
                                site for CES 2018. From initial concept through to manufacture
                                and ultimately the delivery of the project, Triumfo Inc. were
                                incredibly efficient with facilitating any last minute
                                requests that I threw at them.
                            </p>
                            <p>
                                Their local knowledge was invaluable to the successful
                                completion of the project, and I'd have no qualms in using
                                Triumfo Inc. in the future, or recommending them to others.
                                Both myself and my clients came away from the event extremely
                                satisfied.
                            </p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testi-item">
                            <img src="{{ url('/api/images/web/Hangcha.webp') }}" alt="" loading="lazy" />
                            <div class="author-part">
                                <a class="name" href="#">Bob Wang</a>
                                <span class="designation">Marketing Manager</span>
                            </div>
                            <p>
                                All in all, it was a huge success and I appreciate Triumfo's
                                professional work. The construction of the booth was really
                                good.
                            </p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testi-item">
                            <img src="{{ url('/api/images/web/New-chef.webp') }}" alt="" loading="lazy" />
                            <div class="author-part">
                                <a class="name" href="#">G. Lucien Salama</a>
                                <span class="designation">CEO – New Chef</span>
                            </div>
                            <p>
                                "I want to thank Triumfo Inc. for making our National
                                Restaurant Association Booth really stand out this year!
                            </p>
                            <p>
                                The team worked great under pressure, never lost their focus
                                and delivered beautiful designs for us. The floor you
                                recommended made a statement, thank you for your help and such
                                a beautiful visual result."
                            </p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testi-item">
                            <img src="{{ url('/api/images/web/Plum.webp') }}" alt="" loading="lazy" />
                            <div class="author-part">
                                <a class="name" href="#">Elżbieta Łodko</a>
                                <span class="designation">Marketing Manager</span>
                            </div>
                            <p>
                                It was a great experience working with Triumfo, we were
                                extremely delighted with the final outcome of our booth at
                                World Gas Conference 2018, as the team worked really hard and
                                paid close attention to details to bring the booth to life in
                                such a short time frame. Right from initial booth design to
                                final execution, it has been a smooth and easy process. The
                                team was very prompt and supportive and I would definitely
                                recommend Triumfo Inc. to others. Thanks!
                            </p>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination-testimonial mt-2 text-center"></div>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="third-party">
        <div class="container">
            <div class="text-center">
                <a href="{{ url('/trustpilot') }}" target="_blank" rel="nofollow">
                    <img src="{{ url('/api/images/web/trustpilot-test.webp') }}" class="img-fluid img-thumbnail" alt="Trustpilot Triumfo Inc" />
                </a>
                <a href="https://goo.gl/maps/iezUT5h1LsyZoq6L6" target="_blank" rel="nofollow">
                    <img src="{{ url('/api/images/web/Google-Review.webp') }}" class="img-fluid img-thumbnail" alt="Google Review Triumfo Inc" />
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/testimonial.css') }}" />
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Swiper !== 'undefined') {
        new Swiper('.mySwipertestimonial', {
            slidesPerView: 1,
            spaceBetween: 30,
            pagination: {
                el: '.swiper-pagination-testimonial',
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            },
        });
    }
});
</script>
@endpush

