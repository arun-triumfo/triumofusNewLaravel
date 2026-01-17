@extends('layouts.frontend')

@section('content')
@php
    $content = $homeData['content'] ?? [];
    $portfolio = $homeData['portfolio'] ?? [];
    $major_cities = $homeData['major_cities'] ?? [];
    
    // Convert collections to arrays if needed
    if (is_object($portfolio) && method_exists($portfolio, 'toArray')) {
        $portfolio = $portfolio->toArray();
    }
    if (is_object($major_cities) && method_exists($major_cities, 'toArray')) {
        $major_cities = $major_cities->toArray();
    }
@endphp

@include('frontend.components.carousel')

<!-- Category Section -->
<section>
    <div class="category">
        <div class="container">
            <h2 class="main-title text-center">{{ $content['hero']['subtitle'] ?? '' }}</h2>
            <p class="main-disc text-center col-md-10 mx-auto">{{ $content['hero']['description'] ?? '' }}</p>
            <ul class="points">
                @foreach(($content['hero']['stats'] ?? []) as $index => $stat)
                <li>
                    <img src="{{ url('/api/images/web/' . ($stat['icon'] ?? '')) }}" width="45" height="45" alt="{{ $stat['text'] ?? '' }}" />
                    {{ $stat['text'] ?? '' }}
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

<!-- Custom Trade Show Exhibits Section -->
<section>
    <div class="about">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="figure">
                    <img src="{{ url('/api/images/web/' . ($content['sections']['custom_exhibits']['image'] ?? '')) }}" width="1280" height="913" alt="Custom Trade Show Booths" />
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="content">
                    <div>
                        <h3 class="main-title">{{ $content['sections']['custom_exhibits']['title'] ?? '' }}</h3>
                        <p><b>{{ $content['sections']['custom_exhibits']['subtitle'] ?? '' }}</b></p>
                        <p class="mb-2">{{ $content['sections']['custom_exhibits']['description'] ?? '' }}</p>
                        <div class="homelisting">
                            <p><b>Here is our work process:</b></p>
                            <ul>
                                @foreach(($content['sections']['custom_exhibits']['process'] ?? []) as $step)
                                <li><span>{{ $step }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        <p class="mb-2">Stand out at your next event with a custom trade show exhibit booth that attracts, engages, and converts!</p>
                        <div class="">
                            <a href="{{ url(($content['sections']['custom_exhibits']['cta_link'] ?? '')) }}" class="btn btn-custom btn-large">
                                {{ $content['sections']['custom_exhibits']['cta_text'] ?? '' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trade Show Exhibit Booth Rentals Section -->
<section>
    <div class="about">
        <div class="row">
            <div class="col-lg-6 col-md-12 order-2 order-md-1">
                <div class="content">
                    <div>
                        <h3 class="main-title">Trade Show Exhibit Booth Rentals</h3>
                        <p><b>Cost-Effective &amp; Hassle-Free Exhibit Solutions</b></p>
                        <p class="mb-2">
                            Looking for a stunning trade show exhibit booth without the
                            commitment of ownership? Our trade show booth rental services
                            offer a flexible, budget-friendly, and fully customizable solution
                            for exhibitors who want maximum impact with minimal hassle.
                        </p>
                        <p class="mb-2">
                            We provide a wide range of trade show booth rental options in
                            various sizes, allowing you to choose the perfect fit for your
                            event anywhere in the USA.
                        </p>
                        <div class="homelistingtwo">
                            <ul>
                                <li><a href="{{ url('/10x10-trade-show-booth') }}">10x10 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/10x20-trade-show-booth') }}">10x20 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/10x30-trade-show-booth') }}">10x30 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/20x20-trade-show-booth') }}">20x20 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/20x30-trade-show-booth') }}">20x30 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/20x40-trade-show-booth') }}">20x40 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/30x30-trade-show-booth') }}">30x30 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/30x40-trade-show-booth') }}">30x40 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/40x40-trade-show-booth') }}">40x40 Trade Show Booth Rentals</a></li>
                                <li><a href="{{ url('/40x50-trade-show-booth') }}">40x50 Trade Show Booth Rentals</a></li>
                            </ul>
                        </div>
                        <div class="">
                            <a href="{{ url('/trade-show-booth-display-rentals') }}" class="btn btn-custom">
                                Trade Show Booth Rentals
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 order-1 order-md-2">
                <div class="figure">
                    <img src="{{ url('/api/images/web/newtradeshowbooth.jpg') }}" width="1000" height="760" loading="lazy" alt="Trade Show Rentals" />
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Double-Decker Trade Show Exhibit Booth Section -->
<section>
    <div class="about">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="figure">
                    <img src="{{ url('/api/images/web/' . ($content['sections']['double_decker']['image'] ?? '')) }}" width="1164" height="800" alt="Double-Decker Trade Show Booths" />
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="content">
                    <div>
                        <h3 class="main-title">{{ $content['sections']['double_decker']['title'] ?? '' }}</h3>
                        <p><b>{{ $content['sections']['double_decker']['subtitle'] ?? '' }}</b></p>
                        <p class="mb-2">{{ $content['sections']['double_decker']['description'] ?? '' }}</p>
                        <div class="homelisting">
                            <ul>
                                @foreach(($content['sections']['double_decker']['features'] ?? []) as $feature)
                                <li>
                                    <span>{{ $feature['title'] ?? '' }}</span> – {{ $feature['description'] ?? '' }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <p class="mb-2">Make a powerful impression with a double-decker exhibit booth that combines functionality, elegance, and innovation—perfect for high-traffic trade shows!</p>
                        <div class="">
                            <a href="{{ url(($content['sections']['double_decker']['cta_link'] ?? '')) }}" class="btn btn-custom btn-large">
                                {{ $content['sections']['double_decker']['cta_text'] ?? '' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Country Pavilion Exhibit Booth Section -->
<section>
    <div class="about">
        <div class="row">
            <div class="col-lg-6 col-md-12 order-2 order-md-1">
                <div class="content">
                    <div>
                        <h3 class="main-title">{{ $content['sections']['country_pavilion']['title'] ?? '' }}</h3>
                        <p><b>{{ $content['sections']['country_pavilion']['subtitle'] ?? '' }}</b></p>
                        <p class="mb-2">{{ $content['sections']['country_pavilion']['description'] ?? '' }}</p>
                        <div class="homelisting">
                            <ul>
                                @foreach(($content['sections']['country_pavilion']['features'] ?? []) as $feature)
                                <li>
                                    <span>{{ $feature['title'] ?? '' }}</span> – {{ $feature['description'] ?? '' }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <p class="mb-2">Make a lasting impact at global trade shows with a country pavilion booth that highlights your nation's excellence and innovation.</p>
                        <div class="">
                            <a href="{{ url(($content['sections']['country_pavilion']['cta_link'] ?? '')) }}" class="btn btn-custom btn-large">
                                {{ $content['sections']['country_pavilion']['cta_text'] ?? '' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 order-1 order-md-2">
                <div class="figure">
                    <img src="{{ url('/api/images/web/' . ($content['sections']['country_pavilion']['image'] ?? '')) }}" width="1440" height="800" alt="Country Pavilion Booths" />
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Recent Work Section -->
<section>
    <div class="ourrecent">
        <div class="container">
            <h3 class="main-title text-center">Our Recent Trade Show Exhibit Booth Work</h3>
            <p class="main-disc text-center col-md-9 mx-auto">Look at some of our custom trade show exhibits and trade show booth rental solutions that have helped our esteemed clients achieve higher returns from their trade show participation.</p>
            <div class="row mt-5">
                @foreach(array_slice($portfolio, 0, 9) as $item)
                <div class="col-sm-4 p-1">
                    <img src="{{ $item->image_url ?? '' }}" width="461" height="400" alt="{{ $item->alttag ?? 'Portfolio item' }}" />
                </div>
                @endforeach
            </div>
            <div class="text-center">
                <a href="{{ url('/portfolio') }}" class="btn btn-custom">View Portfolio</a>
            </div>
        </div>
    </div>
</section>

<!-- Trade Show Services Across USA Section -->
<section>
    <div class="center-banner">
        <div class="container">
            <h3 class="main-title text-center d-block">Trade Show Exhibit Booth Services Across the USA</h3>
            <p class="main-disc text-center col-md-10 mx-auto text-white" style="font-size: 23px;">
                We provide trade show exhibit booth services across the United States for both national and international exhibitors. Whether you're exhibiting in any major U.S. city, we've got you covered. Below are some of the main cities where we actively operate. Let us know where you're planning to exhibit!
            </p>
            <div class="countrylisting">
                <div class="row">
                    @foreach(array_slice($major_cities, 0, 12) as $city)
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="listing">
                            <a style="text-decoration: none;" href="{{ url('/' . ($city->url ?? '')) }}">{{ $city->citydisplay ?? '' }}</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="text-center">
                <a href="{{ url('/major-exhibiting-cities') }}" class="btn btn-custom">View More</a>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section>
    <div class="contentdiv">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10 text-center">
                    <h2 class="main-title text-center">{{ $content['why_choose_us']['title'] ?? '' }}</h2>
                    <p class="text-center">{{ $content['why_choose_us']['description'] ?? '' }}</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-sm-12">
                    <div class="accordion" id="accordionExample">
                        @foreach(($content['why_choose_us']['features'] ?? []) as $index => $feature)
                        <div class="card">
                            <div class="card-header" id="heading{{ $index }}">
                                <h3 class="mb-0">
                                    <button 
                                        class="btn btn-link btn-block text-left {{ $index === 0 ? '' : 'collapsed' }}" 
                                        type="button" 
                                        data-toggle="collapse" 
                                        data-target="#collapse{{ $index }}" 
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                        aria-controls="collapse{{ $index }}"
                                    >
                                        {{ $feature['title'] ?? '' }}
                                    </button>
                                </h3>
                            </div>
                            <div 
                                id="collapse{{ $index }}" 
                                class="collapse {{ $index === 0 ? 'show' : '' }}" 
                                aria-labelledby="heading{{ $index }}" 
                                data-parent="#accordionExample"
                            >
                                <div class="card-body">
                                    <p>{{ $feature['description'] ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-dark">
    <div class="container">
        <h3 class="main-title text-center text-white">Trade Show Exhibit Booth Success Stories</h3>
        <p class="main-disc text-center col-md-10 mx-auto text-white">
            Discover how our custom trade show exhibit booths have elevated brand experiences across global events. Watch these video testimonials to hear firsthand how we brought our clients' visions to life with innovative design, flawless execution, and dependable service.
        </p>

        <div class="row mt-4">
            <div class="col-sm-12 col-md-4 mb-4">
                <div class="ratio position-relative" style="padding-top: 65%; background-image: url('https://i.ytimg.com/vi/sOuKNnrLzb0/hqdefault.jpg'); background-size: cover; background-position: center;">
                    <lite-youtube
                        videoid="sOuKNnrLzb0"
                        title="Client Testimonial Video 1"
                        style="display: block; width: 100%; height: 100%;">
                    </lite-youtube>
                </div>
            </div>

            <div class="col-sm-12 col-md-4 mb-4">
                <div class="ratio position-relative" style="padding-top: 65%; background-image: url('https://i.ytimg.com/vi/U28Z9Kr90uE/hqdefault.jpg'); background-size: cover; background-position: center;">
                    <lite-youtube
                        videoid="U28Z9Kr90uE"
                        title="Client Testimonial Video 2"
                        style="display: block; width: 100%; height: 100%;">
                    </lite-youtube>
                </div>
            </div>

            <div class="col-sm-12 col-md-4 mb-4">
                <div class="ratio position-relative" style="padding-top: 65%; background-image: url('https://i.ytimg.com/vi/fTs64_NWdUw/hqdefault.jpg'); background-size: cover; background-position: center;">
                    <lite-youtube
                        videoid="fTs64_NWdUw"
                        title="Client Testimonial Video 3"
                        style="display: block; width: 100%; height: 100%;">
                    </lite-youtube>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="{{ url('/testimonials') }}" class="btn btn-custom py-2 px-4">View More Testimonials</a>
        </div>
    </div>
</section>

@endsection

