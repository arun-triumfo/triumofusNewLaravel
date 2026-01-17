@extends('layouts.frontend')

@section('content')
<section>
    <div class="about-banner">
        <div class="container">
            <h1 class="main-title text-white">
                Turnkey Trade Show Booth Services
            </h1>
            <p>
                Triumfo Inc. is one of the leading trade show booth construction
                companies known to provide high-quality and eye-catchy custom trade
                show booths and rentals. We offer turnkey trade show booth services to
                our clients and strive hard to ensure a smooth exhibiting experience
                for them. Our team of highly adept experts has extensive experience in
                the industry and has successfully served innumerable brands and
                companies with world-class services to date.
            </p>
            <a href="{{ url('/get-booth-quotation') }}" class="get-quote btn">
                Get Free Quote
            </a>
        </div>
    </div>
</section>
<section>
    <div class="booth-service">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="items">
                        <div class="icon">
                            <img src="{{ url('/api/images/web/srv1.webp') }}" width="75" height="75" alt="exhibit display companies" class="img-fluid" loading="lazy" />
                        </div>
                        <h3 class="head">3D Design and Concept Development</h3>
                        <p>
                            We have a team of experienced and skillful designers that can
                            easily comprehend your requirements and develop a 3D Design of
                            your trade show booth as per your specifications.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="items">
                        <div class="icon">
                            <img src="{{ url('/api/images/web/srv2.webp') }}" width="75" height="75" alt="exhibition booth builders" class="img-fluid" loading="lazy" />
                        </div>
                        <h3 class="head">Trade Show Booth Production</h3>
                        <p>
                            We have an in-house manufacturing unit equipped with the latest
                            and state-of-the-art equipment to carry out all the processes of
                            your trade show booth production with ease.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="items">
                        <img src="{{ url('/api/images/web/srv3.webp') }}" width="75" height="75" alt="trade show booth contractor" class="img-fluid" loading="lazy" />
                        <h3 class="head">Graphic Design &amp; Printing</h3>
                        <p>
                            Our in-house graphic production unit and our team of proficient
                            graphic designers can provide you with innovative and stunning
                            custom graphics to enhance the look of your trade show booth.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="items">
                        <img src="{{ url('/api/images/web/srv4.webp') }}" width="75" height="75" alt="trade show booth construction" class="img-fluid" loading="lazy" />
                        <h3 class="head">Worldwide Transportation &amp; Logistics</h3>
                        <p>
                            Our Logistics Department resolves the stress of shipping your
                            trade show booth and deliver it safely to the venue of your
                            event from our manufacturing unit at your preferred time.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="items">
                        <img src="{{ url('/api/images/web/srv5.webp') }}" width="75" height="75" alt="trade show builders" class="img-fluid" loading="lazy" />
                        <h3 class="head">Installation &amp; Dismantling</h3>
                        <p>
                            We own a team of expert mechanics that will swiftly handle the
                            complexities related to the installation and dismantling of your
                            trade show booth at the venue of the event.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="items">
                        <img src="{{ url('/api/images/web/srv6.webp') }}" width="75" height="75" alt="exhibition stand contractor" class="img-fluid" loading="lazy" />
                        <h3 class="head">Project Management</h3>
                        <p>
                            We offer comprehensive project management services including
                            on-site supervision by our professionals to tackle any
                            emergencies on the floor and ensure a smooth exhibiting
                            experience for you.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/services.css') }}" />
@endpush

