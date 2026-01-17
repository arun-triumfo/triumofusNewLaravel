@extends('layouts.frontend')

@section('content')
<section class="thanku-banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1>Thank You For Connecting With Us!</h1>
                <p>
                    We have received your message and our expert will soon get back to you.
                </p>
            </div>
        </div>
    </div>
</section>
<section class="thanku-inner">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="th-box">
                    <div class="img-box">
                        <img src="{{ url('/api/images/web/thanks.png') }}" alt="Thank You" />
                    </div>
                    <p>
                        You are now one step closer to a <span>successful</span> and <span>stress-free exhibition experience.</span>
                    </p>
                    <div class="backtohome">
                        <a href="{{ url('/') }}">Return to the Home Page</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/404.css') }}" />
@endpush

