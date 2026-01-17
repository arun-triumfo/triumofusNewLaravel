@extends('layouts.frontend')

@section('content')
<section>
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="main-title text-center mb-4">About Triumfo Inc.</h1>
                <p class="text-center mb-5">
                    Triumfo Inc. is a leading trade show exhibit booth design and rental company with over 25 years of experience in the industry.
                </p>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fa fa-industry fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">25+ Years Experience</h5>
                                <p class="card-text">Over two decades of expertise in trade show booth design and manufacturing.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fa fa-users fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">4650+ Happy Clients</h5>
                                <p class="card-text">Trusted by thousands of businesses across the United States and beyond.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fa fa-project-diagram fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">20800+ Projects</h5>
                                <p class="card-text">Successfully completed projects across five continents.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fa fa-headset fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">24/7 Support</h5>
                                <p class="card-text">Round-the-clock customer support for all your trade show needs.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="{{ url('/contact-us') }}" class="btn btn-custom btn-large">Contact Us Today</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

