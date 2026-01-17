@extends('layouts.frontend')

@section('content')
<section>
    <div class="about-banner">
        <div class="container">
            <h1 class="main-title text-white">Upcoming Trade Shows</h1>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form method="GET" action="{{ url('/upcoming-trade-show') }}">
                        <div class="input-group sreach-group">
                            <input type="search" name="search" class="form-control" placeholder="Search Trade Fairs..." value="{{ $search ?? '' }}" />
                            <input type="submit" name="searchbtn" class="btn btn-search" id="search_btn" value="Search" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="upcomingshow-details">
        <div class="container">
            @if($shows->isEmpty())
                <p class="text-center py-5">No trade shows found.</p>
            @else
                <div class="row" id="hiddenaftersearch">
                    @foreach($shows as $row)
                    @php
                        $start = \Carbon\Carbon::parse($row->start_date);
                        $end = \Carbon\Carbon::parse($row->end_date);
                        $strtdate = str_pad($start->day, 2, '0', STR_PAD_LEFT);
                        $endate = str_pad($end->day, 2, '0', STR_PAD_LEFT);
                        $monthdata = $end->format('M Y');
                    @endphp
                    <div class="col-lg-6 col-12">
                        <div class="service-box">
                            @if($row->event_logo)
                            <img src="{{ url('/uploads/tradeshow/' . $row->event_logo) }}" width="225" height="225" alt="{{ $row->alt_tag ?? $row->event_name }}" loading="lazy" />
                            @endif
                            <div class="service-text">
                                <a style="text-decoration: none;" href="{{ url('/upcoming-trade-show/' . $row->slug) }}" class="head">{{ $row->event_name }}</a>
                                <div class="location">
                                    <i class="fa fa-map-marker" style="margin-bottom: 20px;"></i>
                                    <p>{{ $row->city ?? '' }} <strong>|</strong> {{ $row->country ?? '' }}</p>
                                </div>
                                <div class="location">
                                    <i class="fa fa-calendar" style="margin-bottom: 20px;"></i>
                                    <p>{{ $strtdate }}-{{ $endate }} {{ $monthdata }}</p>
                                </div>
                                <div class="nexbtn">
                                    <a style="text-decoration: none;" href="{{ url('/upcoming-trade-show/' . $row->slug) }}">View Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($shows->hasPages())
                <nav id="locket">
                    <ul class="pagination">
                        <li class="page-item {{ $shows->currentPage() <= 1 ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $shows->previousPageUrl() }}" aria-label="Previous">‹</a>
                        </li>
                        @for($i = 1; $i <= $shows->lastPage(); $i++)
                        <li class="page-item {{ $i == $shows->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $shows->url($i) }}">{{ $i }}</a>
                        </li>
                        @endfor
                        <li class="page-item {{ $shows->currentPage() >= $shows->lastPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $shows->nextPageUrl() }}" aria-label="Next">›</a>
                        </li>
                    </ul>
                </nav>
                @endif
            @endif
        </div>
    </div>
</section>
<section>
    <div class="content-sec" id="gontech">
        <div class="container">
            <p>Trade shows, exhibitions, and conferences in the USA are effective platforms to strengthen your brand recognition value and take your business to the next level of success. Top trade shows in the USA offer excellent opportunities to make in-person connections through face-to-face interactions.</p>
            <p>The following trade show directory can be a valuable branding and marketing tool for your business. It comprises some of the biggest trade shows in the USA across various industries. Explore and identify top trade shows in the USA that can drive your brand to get ahead of your competition.</p>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/upcoming-show.css') }}" />
@endpush

