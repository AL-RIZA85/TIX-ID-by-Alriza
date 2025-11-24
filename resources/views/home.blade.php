@extends('template.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
        </div>
    @endif

    @if (Session::get('logout'))
        <div class="alert alert-warning">{{ Session::get('logout') }}</div>
    @endif

    <div class="dropdown">
        <button class="btn btn-light w-100 text-start dropdown-toggle" type="button" id="dropdownMenuButton"
            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
            <i class="fa-solid fa-location-dot"></i> Bogor
        </button>
        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="#">Jakarta Timur</a></li>
            <li><a class="dropdown-item" href="#">Jakarta Barat</a></li>
            <li><a class="dropdown-item" href="#">Depok</a></li>
        </ul>
    </div>


    <div id="carouselBasicExample" class="carousel slide carousel-fade" data-mdb-ride="carousel" data-mdb-carousel-init>
        <
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="2"
                aria-label="Slide 3"></button>
        </div>


        <div class="carousel-inner">

            <div class="carousel-item active">
                <img style="height:600px"
                    src="https://cdn.prod.website-files.com/65e2676f627f082a44ccd23b/66a1979ca04adf047a9b96d8_Social-Reveal-B-16_9-Ultraman-Rising-Poster.jpg"
                    class="d-block w-100" alt="Sunset Over the City" />
                <div class="carousel-caption d-none d-md-block">
                    <h5>First slide label</h5>
                    <p>Nulla vitae elit libero, a pharetra augue mollis interdum.</p>
                </div>
            </div>


            <div class="carousel-item">
                <img style="height:600px"
                    src="https://beam-images.warnermediacdn.com/BEAM_LWM_DELIVERABLES/47556360-0bbf-4e3d-8d6d-53a0179e2153/782d435d-f13f-4d4b-ac33-50b49759e202?host=wbd-images.prod-vod.h264.io&partner=beamcom"
                    class="d-block w-100" alt="Canyon at Nigh" />
                <div class="carousel-caption d-none d-md-block">
                    <h5>Second slide label</h5>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>


            <div class="carousel-item">
                <img style="height:600px"
                    src="https://e0.pxfuel.com/wallpapers/501/336/desktop-wallpaper-movie-poster-cool-movie-posters.jpg"
                    class="d-block w-100" alt="Cliff Above a Stormy Sea" />
                <div class="carousel-caption d-none d-md-block">
                    <h5>Third slide label</h5>
                    <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur.</p>
                </div>
            </div>
        </div>
     

        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-clapperboard"></i>
                <h5 class="ms-2 mt-2">Sedang Tayang</h5>
            </div>

            <div>
                <a href="{{route('home.movie.all')}}" class="btn btn-warning rounded-pill">Semua</a>
            </div>
        </div>
    </div>

    <div class="container d-flex gap-2">
        <a href="{{route('home.movie.all')}}" class="btn btn-outline-primary rounded-pill">Semua film</a>
        <button class="btn btn-outline-primary rounded-pill">XXI</button>
        <button class="btn btn-outline-primary rounded-pill">Cinepolis</button>
        <button class="btn btn-outline-primary rounded-pill">Imax</button>
    </div>

    <div class="container d-flex gap-2 mt-5 justify-content-center">
        @foreach ($movies as $key =>$item )
        <div class="card" style="width: 18rem;">
            <img src="{{asset('storage/'.$item['poster'])}}" class="card-img-top"
                alt="Sunset Over the Sea" style="height: 350px; object-fit:cover" />
            <div class="card-body bg-primary text-warning" style="padding: 0 !important; text-align:center;">
                <p class="card-text" style="padding: 0 !important; text-align:center;">
                    <a href="{{ route('schedules.detail', $item['id']) }} " class="text-warning">Beli tiket</a>
                </p>
            </div>
        </div>
        @endforeach
    </div>

    <footer class="bg-body-tertiary text-center text-lg-start mt-5">
        <!-- Copyright -->
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2020 Copyright:
            <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
        </div>
        <!-- Copyright -->
    </footer>
    <!-- Carousel wrapper -->
@endsection
