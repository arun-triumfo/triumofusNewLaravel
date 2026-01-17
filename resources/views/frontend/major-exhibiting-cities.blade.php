@extends('layouts.frontend')

@section('content')
<section>
    <div class="about-banner">
        <div class="container">
            <h1 class="main-title text-white">Triumfo Inc.</h1>
            <a class="get-quote" href="{{ url('/get-booth-quotation') }}">Get Free Quote</a>
        </div>
    </div>
</section>

<section>
    <div class="location">
        <div class="container">
            @if(isset($citydata['regions']['america']))
                @include('frontend.components.region-section', [
                    'title' => $citydata['regions']['america']['title'],
                    'cities' => $citydata['regions']['america']['cities']
                ])
            @endif

            @if(isset($citydata['regions']['europe']))
                @include('frontend.components.region-section', [
                    'title' => $citydata['regions']['europe']['title'],
                    'cities' => $citydata['regions']['europe']['cities']
                ])
            @endif

            @if(isset($citydata['regions']['middle_east']))
                @include('frontend.components.region-section', [
                    'title' => $citydata['regions']['middle_east']['title'],
                    'cities' => $citydata['regions']['middle_east']['cities']
                ])
            @endif
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/major-cities.css') }}" />
@endpush

