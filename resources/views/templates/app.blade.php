<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf_token" content="{{ csrf_token() }}">
    {{-- $title diambil dari extends ['title' => '...'] --}}
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    {{-- icon bar --}}
    {{-- asset() : memanggil file yg ada di folder public --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/logo-apotek.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"
        rel="stylesheet">


    {{-- stack : wadah penampung content dinamis namun optional (tidak selalu digunakan) biasanya untuk wadah styling tambahan atau script tambahan --}}
    @stack('style')
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="#">APOTEK</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                @if (Auth::check())
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            {{-- Route::is -> mengecek name route yg lg diakses --}}
                            {{-- kalau name route yg lg diakses itu welcome, kasih class active (warna teks item), kalau bukan active ga dimunculin (warna teks abu-abu) --}}

                        </li>
                        <li class="nav-item">
                            {{-- pemanggilan route pada href :
                            1. path (/)
                            2. name -> {{ route('name_routenya') }} : lebih baik
                        --}}
                            <a class="nav-link {{ Route::is('landing_page') ? 'active' : '' }}"
                                href="{{ route('landing_page') }}">Landing</a>
                        </li>
                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('medicines') ? 'active' : '' }}"
                                    href="{{ route('medicines') }}">Data Obat</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('user') ? 'active' : '' }}"
                                    href="{{ route('user') }}">kelola akun</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('orders.admin') ? 'active' : '' }}"
                                    href="{{ route('orders.admin') }}">Data Pembelian</a>
                                
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('orders') ? 'active' : '' }}"
                                    href="{{ route('orders') }}">Pembelian</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}">Logout</a>
                        </li>
                    </ul>
                    @yield('search')
                    @yield('register-btn')

                    </form>
                @endif
            </div>
        </div>
    </nav>

    <div class="container">
        {{-- wadah untuk penampung content yg berbeda ditiap halamannya --}}
        @yield('content-dinamis')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>


    @stack('script')
</body>

</html>
