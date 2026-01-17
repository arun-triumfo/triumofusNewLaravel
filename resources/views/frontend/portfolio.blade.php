@extends('layouts.frontend')

@section('content')
<section>
    <div class="about-banner">
        <div class="container">
            <h1 class="main-title text-white">Portfolio</h1>
            <div class="breadcrumb">
                <ul>
                    <li>
                        <a href="{{ url('/') }}">
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <span>Portfolio</span>
                    </li>
                </ul>
            </div>
            <a class="get-quote" href="{{ url('/get-booth-quotation') }}">Get Free Quote</a>
        </div>
    </div>
</section>
<section>
    <div class="portfoliobg">
        <div class="container-fluid">
            <ul>
                @foreach($porfoliodata as $item)
                <li>
                    <div class="figure">
                        <div class="gallery-img">
                            <a href="{{ $item->image_url ?? '' }}" data-fancybox="triumfoinc">
                                <img
                                    src="{{ $item->image_url ?? '' }}"
                                    loading="lazy"
                                    width="2026"
                                    height="1512"
                                    alt="{{ $item->alttag ?? 'Portfolio item' }}"
                                />
                            </a>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/portfolio.css') }}" />
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined' && $.fancybox) {
        $('[data-fancybox="triumfoinc"]').fancybox({
            loop: true,
            buttons: ['close'],
            animationEffect: 'fade',
            transitionEffect: 'slide'
        });
    }
});
</script>
@endpush

