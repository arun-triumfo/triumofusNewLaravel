@extends('layouts.frontend')

@section('content')
<section>
    <div class="about-banner">
        <div class="container">
            <h1 class="main-title text-white">Triumfo Inc.</h1>
            <a href="{{ url('/get-booth-quotation') }}" class="get-quote btn">
                Get Free Quote
            </a>
        </div>
    </div>
</section>
<section>
    <div class="blogbg">
        <div class="container">
            <div class="row">
                @foreach($blogdata as $post)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="column">
                        <div class="figure">
                            @if($post->blogimg)
                            <img
                                src="{{ url('/api/images/uploads/blog/' . $post->blogimg) }}"
                                width="1024"
                                height="772"
                                alt="{{ $post->alttag ?? $post->blogtitle }}"
                                loading="lazy"
                            />
                            @endif
                        </div>
                        <div class="caption">
                            <div class="title">{{ $post->blogtitle }}</div>
                            <div class="shrtdesc">
                                <p>{{ Str::limit(strip_tags($post->blogdesc ?? ''), 140) }}</p>
                            </div>
                            <div class="learanmore">
                                <a href="{{ url('/blog/' . $post->url) }}">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @if($blogdata->hasPages())
            <nav class="pagination-main">
                <ul class="pagination">
                    <li class="page-item {{ $blogdata->currentPage() <= 1 ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $blogdata->previousPageUrl() ?? '#' }}" aria-label="Previous">‹</a>
                    </li>
                    @for($i = 1; $i <= $blogdata->lastPage(); $i++)
                    <li class="page-item {{ $i == $blogdata->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $blogdata->url($i) }}">{{ $i }}</a>
                    </li>
                    @endfor
                    <li class="page-item {{ $blogdata->currentPage() >= $blogdata->lastPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $blogdata->nextPageUrl() ?? '#' }}" aria-label="Next">›</a>
                    </li>
                </ul>
            </nav>
            @endif
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/blog.css') }}" />
@endpush

