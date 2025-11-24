{{-- import templates --}}
@extends('templates.app')

{{-- ngisi yield --}}
@section('content')
    @if (Session::get('success'))
        {{-- Auth::user() : mengambil data user yang login --}}
        <div class="alert alert-success">{{ Session::get('success') }}<b>Selamat Datang, {{ Auth::user()->name }}</b></div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning">{{ Session::get('logout') }}
        </div>
    @endif
    <div class="dropdown">
        <button class="btn btn-light w-100 text-start dropdown-toggle" type="button" id="dropdownMenuButton"
            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
            <i class="fa-solid fa-location-dot"></i> Bogor
        </button>
        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="#">Jakarta Timur</a></li>
            <li><a class="dropdown-item" href="#">Bandung</a></li>
            <li><a class="dropdown-item" href="#">Sukabumi</a></li>
        </ul>
    </div>
    <!-- Carousel wrapper -->
    <div id="carouselBasicExample" class="carousel slide carousel-fade" data-mdb-ride="carousel" data-mdb-carousel-init>
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="2"
                aria-label="Slide 3"></button>
        </div>

        <!-- Inner -->
        <div class="carousel-inner">
            <!-- Single item -->
            <div class="carousel-item active">
                <img style="height:700px" src="https://asset.tix.id/microsite_v2/c0ca475a-7eeb-44c4-b556-8adf89af790c.jpeg"
                    class="d-block w-100" alt="First slide" />
                <div class="carousel-caption d-none d-md-block">
                    <p>Mau Nonton Film Dan Pesan Tiketnya Ga Ribet?<br>Pesan Di TIX ID Ajaaa</p>
                </div>
            </div>


            <!-- Single item -->
            <div class="carousel-item">
                <img style="height: 700px" src="https://asset.tix.id/microsite_v2/31b7c5fb-2326-4bc3-a377-3a1a47ffb90e.webp"
                    class="d-block w-100" alt="Canyon at Nigh" />
                <div class="carousel-caption d-none d-md-block">
                    <p>Wah Ada Promo Spesial Nih!</p>
                </div>
            </div>

            <!-- Single item -->
            <div class="carousel-item">
                <img style="height: 700px" src="https://asset.tix.id/microsite_v2/d2b394a8-caae-4e0b-b455-7fdb2139ec29.webp"
                    class="d-block w-100" alt="Cliff Above a Stormy Sea" />
                <div class="carousel-caption d-none d-md-block">
                    <p>Pakai Gopay dan DANA untuk pembayaran lebih mudah!</p>
                </div>
            </div>
        </div>
        <!-- Inner -->

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- Carousel wrapper -->

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-clapperboard"></i>
                <h5 class="ms-2 mt-2">Now Playing</h5>
            </div>
            <div>
                <a href="{{ route('home.movies.all') }}" class="btn btn-warning rounded-pill"> Semua</a>
            </div>
        </div>
    </div>

    <div class="container d-flex gap-2">
        {{-- gap 2 : jarak antar komponen --}}
        <a href="{{ route('home.movies.all') }}" class="btn btn-outline-primary rounded-pill">Semua Film</a>
        <button class="btn btn-outline-secondary rounded-pill">XXI</button>
        <button class="btn btn-outline-secondary rounded-pill">Cinepolis</button>
        <button class="btn btn-outline-secondary rounded-pill">Imax</button>
    </div>

    <!-- Wrapper Cards -->
    <div class="d-flex justify-content-center gap-3 mt-4">
        @foreach ($movies as $key => $item)
            <div class="card" style="width: 18rem;">
                <img src="{{ asset('storage/' . $item['poster']) }}" class="card-img-top" alt="Sunset Over the Sea"
                    style="height: 450px; object-fit:cover" />
                <div class="card-body text-warning" style="background:#0d3b66; border-radius:0 0 .375rem .375rem; padding:0;"> <!-- Ini Untuk Style Beli Tiketnya Di Custom -->
                    <p class="card-text" style="padding:0; !important; text-align:center">
                        <a href="{{ route('schedules.detail', $item['id']) }}" class="text-warning">BELI TIKET</a>
                    </p>
                </div>
            </div>
        @endforeach
    </div>


    <footer class="bg-body-tertiary text-center text-lg-start mt-5">
        <!-- Copyright -->
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2020 Copyright:
            <a class="text-body" href="https://mdbootstrap.com/">TIXID.com</a>
        </div>
        <!-- Copyright -->
    </footer>
@endsection
