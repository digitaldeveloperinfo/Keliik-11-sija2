<section class="home-slider-area slider-default bg-img" data-bg-img="{{ asset('storage/'.$hero->url_img) }}">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <!-- Start Slide Item -->
        <div class="slider-content-area" data-aos="fade-zoom-in" data-aos-duration="1300">
          <h5>{{ $hero->judul2 }}</h5>
          <h2>Your Health <span>Is Our Priority</span></h2>
        </div>
        <!-- End Slide Item -->
        <div class="swiper-container service-slider-container">
          <div class="swiper-wrapper service-slider service-category">
            @foreach($services as $service)
            <div class="swiper-slide category-item">
              <div class="icon">
                <i class="icofont-stethoscope-alt"></i>
              </div>
              <h4>{{ $service->poli }}</h4>
              <p>{{ $service->deskripsi }}</p>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</section>