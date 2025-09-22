@extends('templates.app', ['title' => 'Welcome to APOTEK - Your Health Partner'])

@section('content-dinamis')
@if (session('failed'))
<div class="alert alert-danger text-center w-50 mx-auto">
    {{ session('failed') }}
</div>
@endif


    <div class="container mt-5">
        <header class="text-center mb-5">   {{-- user() = model --}}
            <h1 class="display-4">Welcome {{ Auth::user()->name }}</h1>
            <p class="lead">Your Trusted Health Partner</p>
        </header>

        <section class="row mb-5 align-items-center">
            <div class="col-md-6">
                <h2>About Us</h2>
                <p>APOTEK is your one-stop solution for all your pharmaceutical needs. With a wide range of medicines, health products, and expert advice, we're committed to keeping you and your family healthy.</p>
            </div>
            <div class="col-md-6">
                <img src="https://i.pinimg.com/originals/4d/04/32/4d0432bb05c8def9fa01017aa50bfbcd.gif" alt="Pharmacy interior" class="img-fluid rounded shadow">
            </div>
        </section>

        <section class="row mb-5">
            <div class="col-md-4">
                <div class="card h-100 shadow">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="Wide Selection">
                    <div class="card-body text-center">
                        <h3>Wide Selection</h3>
                        <p>Browse through our extensive catalog of medicines and health products.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="Expert Advice">
                    <div class="card-body text-center">
                        <h3>Expert Advice</h3>
                        <p>Get professional advice from our team of licensed pharmacists.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow">
                    <img src="https://via.placeholder.com/400x300" class="card-img-top" alt="Fast Delivery">
                    <div class="card-body text-center">
                        <h3>Fast Delivery</h3>
                        <p>Enjoy quick and reliable delivery right to your doorstep.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="text-center mb-5">
            <h2 class="mb-4">Featured Products</h2>
            <div class="row">
                @for ($i = 1; $i <= 4; $i++)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 shadow">
                            <img src="https://via.placeholder.com/300x200" alt="Product {{$i}}" class="card-img-top">
                            <div class="card-body">
                                <h5 class="card-title">Product {{$i}}</h5>
                                <p class="card-text">Brief description of Product {{$i}}</p>
                                <a href="#" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </section>

        <section class="text-center bg-light py-5 rounded shadow">
            <h2>Contact Us</h2>
            <p>Have questions? Reach out to us!</p>
            <p><i class="fas fa-phone"></i> +1234567890</p>
            <p><i class="fas fa-envelope"></i> info@apotek.com</p>
            <a href="#" class="btn btn-lg btn-success">Contact Us</a>
        </section>
    </div>
@endsection
