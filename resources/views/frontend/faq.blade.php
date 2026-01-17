@extends('layouts.frontend')

@section('content')
<section>
    <div class="about-banner">
        <div class="container">
            <h1 class="main-title text-white">Faq</h1>
        </div>
    </div>
</section>
<section>
    <div class="faqbg">
        <div class="container">
            <div class="tabbutton">Why should I hire a stand builder?</div>
            <div class="tabcaption">
                <p>
                    A professional stand builder knows the importance of a good
                    exhibition stand. They embody your brand personality and highlight
                    your key marketing message. An expertly designed booth can help you
                    attract a maximum number of visitors and boost brand recall value as
                    well.
                </p>
            </div>
            <div class="tabbutton">Do you ship?</div>
            <div class="tabcaption">
                <p>
                    Yes, we do it. We possess a fleet of vehicles. This way, we ensure
                    that your booth is always in professional and competent hands that
                    take care of it throughout the way – right from the workshop to the
                    exhibition venue.
                </p>
            </div>
            <div class="tabbutton">Do you provide booth graphics?</div>
            <div class="tabcaption">
                <p>
                    Yes. We have an excellent in-house design studio &amp; own
                    production facilities. Our client servicing team works closely with
                    clients to ensure the best of design and fabrication. We employ
                    latest and competent design software solutions to produce graphics
                    of any kind. The execution of a stand design is structured on a
                    phased approach that rests on a platform of absolute planning;
                    defining all the parameters necessary for a perfect stall design.
                </p>
            </div>
            <div class="tabbutton">
                Do you offer booth storage and warehousing?
            </div>
            <div class="tabcaption">
                <p>
                    Yes. If you want to use your stand at multiple shows year after
                    year, then you must check our storage costs as displayed as option
                    on all of our booth design quotes.
                </p>
            </div>
            <div class="tabbutton">
                Who will manage my booth design project in your office?
            </div>
            <div class="tabcaption">
                <p>
                    Once you've decided to hire us for designing and building your
                    exhibit stand, we will assign a dedicated project manager who'll
                    make sure that your stand is delivered right on time and
                    construction costs fall within your budget.
                </p>
            </div>
            <div class="tabbutton">Where are you located or based?</div>
            <div class="tabcaption">
                <p>Our office is located in Las Vegas.</p>
            </div>
            <div class="tabbutton">Do you offer booth building in Europe?</div>
            <div class="tabcaption">
                <p>
                    Yes. We've built, shipped and installed exhibition stands throughout
                    Europe.
                </p>
            </div>
            <div class="tabbutton">What type of stands do you build?</div>
            <div class="tabcaption">
                <p>
                    We specialize in high-quality bespoke custom exhibition stands,
                    modular exhibition stand, and double-decker exhibition stand. We
                    undertake all elements of the exhibition build process, from concept
                    to completion.
                </p>
            </div>
            <div class="tabbutton">How old is your establishment?</div>
            <div class="tabcaption">
                <p>
                    We have 25+ years of extensive experience in the exhibition
                    industry, with a blend of enthusiastic and creative designers,
                    highly-skilled workers, and a wide network of associates.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/faq.css') }}" />
@endpush

