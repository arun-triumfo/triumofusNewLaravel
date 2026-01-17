@extends('layouts.frontend')

@section('content')
<section>
    <div class="booth-idea-banner">
        <div class="container">
            <h1 class="main-title text-white">Search & Select Trade Show Booth Rental</h1>
            <p class="main-disc text-white">Achieve maximum visitor engagement at your next event with our cost-effective trade show booth display rentals.</p>
            <p class="main-disc text-white">Let us drive your brand value to new heights.</p>
            <div class="searchbox row">
                <div class="inputtop col-sm-4">
                    <select class="form-control" name="cityselection" id="cityselection">
                        <option value="">Select City</option>
                        <option value="Las Vegas">Las Vegas</option>
                        <option value="Chicago">Chicago</option>
                        <option value="Orlando">Orlando</option>
                        <option value="Anaheim">Anaheim</option>
                        <option value="San Diego">San Diego</option>
                        <option value="Los Angeles">Los Angeles</option>
                        <option value="Atlanta">Atlanta</option>
                        <option value="New York">New York</option>
                    </select>
                </div>
                <div class="inputtop col-sm-4">
                    <select class="form-control" name="boothsizeselection" id="boothsizeselection">
                        <option value="">Select Booth Size</option>
                        <option value="10x10">10x10</option>
                        <option value="10x20">10x20</option>
                        <option value="10x30">10x30</option>
                        <option value="20x20">20x20</option>
                        <option value="20x30">20x30</option>
                        <option value="20x40">20x40</option>
                        <option value="30x30">30x30</option>
                        <option value="30x40">30x40</option>
                        <option value="40x40">40x40</option>
                    </select>
                </div>
                <div class="inputtop col-sm-4">
                    <button class="bottonsearch btn" onclick="searchBooths()">Search</button>
                </div>
            </div>
            <div id="search-error" class="alert alert-warning mt-2" style="display:none;"></div>
        </div>
    </div>
</section>

<section id="howwork">
    <div class="process-sec-bg">
        <div class="container">
            <h2 class="head-top text-center d-block">How It Works</h2>
            <p>Get a visually stunning, space-efficient, and highly functional exhibition booth rental with us and gain maximum visitor engagement at your next event. Our professionals follow a streamlined process for trade show rentals to make your exhibit experience smooth. Let us come together to drive your brand value to new heights.</p>
        </div>
    </div>
</section>

<section id="hiddenaftersearch">
    <div class="process">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="process-box">
                        <ul>
                            <li>
                                <h3>Booth Selection & Customization</h3>
                                <p>Explore our range of exhibit booth design rentals by size and budget. We alter any of the designs to match your brand & exhibition goals.</p>
                            </li>
                            <li>
                                <h3>In House Production & Shipping</h3>
                                <p>We build your trade show booth in our in-house manufacturing facility and ship it to the event venue after completion.</p>
                            </li>
                            <li>
                                <h3>On-Site Install And Management</h3>
                                <p>Our team installs your trade show booth and a dedicated project manager stays with you for on-site management services.</p>
                            </li>
                            <li>
                                <h3>Post Show Dismantle & Storage</h3>
                                <p>After the show concludes, our team carefully dismantles the entire booth to avoid any damage and ensure safe storage.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="booth-items">
        <div class="container">
            <div class="row" id="ajax_result"></div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/booth-idea.css') }}" />
@endpush

@push('scripts')
<script>
function searchBooths() {
    const boothSize = document.getElementById('boothsizeselection').value;
    const errorDiv = document.getElementById('search-error');
    
    if (!boothSize) {
        errorDiv.textContent = 'Please select a booth size.';
        errorDiv.style.display = 'block';
        return;
    }
    
    errorDiv.style.display = 'none';
    const ajaxResult = document.getElementById('ajax_result');
    ajaxResult.innerHTML = '<div class="text-center p-5"><p>Searching...</p></div>';
    
    const formData = new FormData();
    formData.append('datasearch', boothSize);
    
    fetch('{{ url("/getsearchbooth") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(response => response.text())
    .then(html => {
        ajaxResult.innerHTML = html;
        document.getElementById('howwork').style.display = 'none';
        document.getElementById('hiddenaftersearch').style.display = 'none';
    })
    .catch(error => {
        errorDiv.textContent = 'Search failed. Please try again.';
        errorDiv.style.display = 'block';
    });
}
</script>
@endpush

