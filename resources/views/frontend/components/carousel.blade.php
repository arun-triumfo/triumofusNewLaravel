<section>
    <div id="carouselExampleAutoplaying" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ url('/api/images/web/booth-design-banner.webp') }}" width="1920" height="813" class="d-block w-100" alt="trade show booth design companies" />
            </div>
            <div class="carousel-item">
                <img src="{{ url('/api/images/web/custom-booth-design-banner.webp') }}" width="1920" height="813" class="d-block w-100" alt="requirements" />
            </div>
            <div class="carousel-item">
                <img src="{{ url('/api/images/web/trade-show-booth-banner.webp') }}" width="1354" height="573" class="d-block w-100" alt="tell us your requirements" />
            </div>
        </div>
        
        <div class="carousel-caption">
            <h1 class="head">Trade Show Exhibit Booth <span>Design, Build, Deliver</span></h1>
        </div>
        
        <a class="carousel-control-prev" href="#carouselExampleAutoplaying" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleAutoplaying" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
        
        <ol class="carousel-indicators">
            <li data-target="#carouselExampleAutoplaying" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleAutoplaying" data-slide-to="1"></li>
            <li data-target="#carouselExampleAutoplaying" data-slide-to="2"></li>
        </ol>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.getElementById('carouselExampleAutoplaying');
    if (!carousel) return;
    
    let idx = 0;
    const slides = carousel.querySelectorAll('.carousel-item');
    const switchSlide = () => {
        slides.forEach((s, i) => s.classList.toggle('active', i === idx));
        idx = (idx + 1) % slides.length;
    };
    const timer = setInterval(switchSlide, 5000);
});
</script>

