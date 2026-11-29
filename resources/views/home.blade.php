@extends('layouts.app')

@section('title', 'Home | KapeLink')

@section('content')

    <!-- ===== Hero image slider (Member 1 JS feature) ===== -->
    <section class="hero-slider" id="heroSlider">
        <div class="slide active" style="background-image: url('{{ asset('images/coffeebean.jpg') }}')"></div>
        <div class="slide" style="background-image: url('{{ asset('images/arabica.jpg') }}')"></div>
        <div class="slide" style="background-image: url('{{ asset('images/robusta.jpg') }}')"></div>
        <div class="slide" style="background-image: url('{{ asset('images/liberica.jpg') }}')"></div>

        <button class="slider-arrow prev" id="prevSlide" type="button">&#10094;</button>
        <button class="slider-arrow next" id="nextSlide" type="button">&#10095;</button>

        <div class="slider-dots" id="sliderDots"></div>
    </section>

    <!-- ===== Hero text ===== -->
    <section class="hero">
        <h1>Freshly Roasted Beans, Brewed for Everyday Connection</h1>
        <p>KapeLink brings locally sourced coffee beans straight from roasters to your cup.</p>
    </section>

    <!-- ===== Products ===== -->
    <section class="products">
        <h2>Products We Offer</h2>
        <p class="products-sub">Discover some of our coffee selections.</p>

        <div class="product-grid">
            <div class="product-card">
                <img src="{{ asset('images/arabica.jpg') }}" alt="Arabica Coffee">
                <div class="product-body">
                    <h3>Arabica Coffee</h3>
                    <p>Smooth flavor with a sweet aroma.</p>
                    <span class="price">&#8369;530.00 / 250g</span>
                </div>
            </div>

            <div class="product-card">
                <img src="{{ asset('images/robusta.jpg') }}" alt="Robusta Coffee">
                <div class="product-body">
                    <h3>Robusta Coffee</h3>
                    <p>Strong and bold with a rich, nutty kick.</p>
                    <span class="price">&#8369;450.00 / 250g</span>
                </div>
            </div>

            <div class="product-card">
                <img src="{{ asset('images/liberica.jpg') }}" alt="Liberica (Barako) Coffee">
                <div class="product-body">
                    <h3>Liberica (Barako) Coffee</h3>
                    <p>Distinctly rich with a woody, smoky depth.</p>
                    <span class="price">&#8369;450.00 / 250g</span>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush
