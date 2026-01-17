<h2 class="main-title">
    <span>{{ $title }}</span>
</h2>
<div class="row justify-content-center">
    @foreach($cities as $city)
    <div class="col-sm-3">
        <div class="cityname">
            @if($city->url === 'https://www.triumfo.ae/')
                <a href="https://www.triumfo.ae">{{ $city->display_name }}</a>
            @else
                <a href="{{ url('/' . $city->url) }}">{{ $city->display_name }}</a>
            @endif
        </div>
    </div>
    @endforeach
</div>

