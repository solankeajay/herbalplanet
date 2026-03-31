<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" integrity="sha512-TfvAXX5KjzM5mP26p55/i8u5leadjKr7f0r+5n9Bv7FQUL8fRMjUNuQX6uQyJqTzSNYqBpW2So+ZClvK1xF3kw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Styles / Scripts -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="{{ asset('assets/hero-section.css') }}" rel="stylesheet">
       
    </head>
    <body>
        
        <header class="hero-section position-relative overflow-hidden">
            <div class="hero-navbar sticky-top bg-white shadow-sm" style="z-index:1020;">
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-center">
                        <a href="/" class="d-flex align-items-center justify-content-center gap-2 text-decoration-none">
                            <img src="{{ asset('assets/HerbalPlanet.png') }}" alt="HerbalPlanet" width="150" >
                        </a>
                    </div>
                </div>
            </div>

            <div class="container-fluid px-2 px-lg-5 py-3">
                <div class="row">
                    <div class="col-lg-5 col-md-5 left-card">
                        <div class="hero-left overflow-hidden position-relative">
                            <img src="{{ asset('assets/HI1.png') }}" alt="Hero background" class="w-100 h-100">
                            <div class="hero-left-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-start">
                                <p class="text-uppercase fw-semibold mb-2">Everyday Wellness</p>
                                <h1 class="fw-bold mb-0">Clean Nutrition.</h1>
                                <h1 class="fw-bold mb-3">Real Balance.</h1>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="#" class="btn btn-success">Shop Wellness</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 middle-card">
                        <div class="bg-white mb-3 position-relative">
                            <img src="{{ asset('assets/hi7.png') }}" alt="Top Picks" class="img-fluid">
                            <div class="hero-left-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-end">
                                <p class=" mb-3">Top Picks</p>
                                <p class="">Health essentials</p>
                            </div>  
                        </div>
                        <div class="bg-white mb-3 position-relative">
                            <img src="{{ asset('assets/HI2.png') }}" alt="Shop Now" class="img-fluid">
                            <div class="hero-left-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-end">
                                <p class=" mb-3">Shop Now</p>
                                <p class="">Everyday essentials</p>
                            </div>  
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 right-card">
                        <div class="position-relative">
                            <img src="{{ asset('assets/Your-Favorite-Tea-Just-Got-a-New-Flavor.png') }}" alt="Your Favourite Green Tea" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <section class="popular-section px-2 px-lg-5 py-3">
            <div class="container-fluid px-2 px-lg-5 py-5">
                <div class="d-flex flex-column flex-md-row align-items-start justify-content-between mb-4">
                    <h2 class="section-title mb-3 mb-md-0">Popular Products</h2>
                    <a href="#" class="shop-now-btn">Shop Now</a>
                </div>

                <div class="row g-3 g-md-4">
                    <div class="col-12 col-md-4 col-lg-4 col-xl-2">
                        <div class="popular-product-card">
                            <div class="position-relative ">
                                <span class="popular-product-tag">New</span>
                                <span class="popular-product-discount">-12%</span>
                                <img src="{{ asset('assets/615U24nJ6CL._SY450_.jpg') }}" alt="Keune Care Absolute Shampoo">
                            </div>
                            <div class="popular-product-info">
                                <div class="popular-product-brand">Brand: KEUNE</div>
                                <div class="popular-product-title">Keune Care Absolute</div>
                                <div class="popular-product-price">
                                    <span>
                                        <del>₹ 1,299.00</del>
                                    </span>
                                    <br>
                                    <span>
                                        ₹ 1,149.00
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 col-lg-4 col-xl-2">
                        <div class="popular-product-card">
                            <div class="position-relative ">
                                <span class="popular-product-tag">New</span>
                                <span class="popular-product-discount">-13%</span>
                                <img src="{{ asset('assets/615U24nJ6CL._SY450_.jpg') }}" alt="Keune Care Derma Shampoo">
                            </div>
                            <div class="popular-product-info">
                                <div class="popular-product-brand">Brand: KEUNE</div>
                                <div class="popular-product-title">Keune Care Derma E</div>
                                <div class="popular-product-price">
                                    <span>
                                        <del>₹ 1,200.00</del>
                                    </span>
                                    <br>
                                    <span>
                                        ₹ 1,049.00
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 col-lg-4 col-xl-2">
                        <div class="popular-product-card">
                            <div class="position-relative ">
                                <span class="popular-product-tag">New</span>
                                <span class="popular-product-discount">-9%</span>
                                <img src="{{ asset('assets/615U24nJ6CL._SY450_.jpg') }}" alt="Keune Care Tinta Shampoo">
                            </div>
                            <div class="popular-product-info">
                                <div class="popular-product-brand">Brand: KEUNE</div>
                                <div class="popular-product-title">Keune Care Tinta Co</div>
                                <div class="popular-product-price">
                                    <span>
                                        <del>₹ 1,600.00</del>
                                    </span>
                                    <br>
                                    <span>
                                        ₹ 1,449.00
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 col-lg-4 col-xl-2">
                        <div class="popular-product-card">
                            <div class="position-relative ">
                                <span class="popular-product-tag">New</span>
                                <span class="popular-product-discount">-9%</span>
                                <img src="{{ asset('assets/615U24nJ6CL._SY450_.jpg') }}" alt="Keune Care Vital Nutrition">
                            </div>
                            <div class="popular-product-info">
                                <div class="popular-product-brand">Brand: KEUNE</div>
                                <div class="popular-product-title">Keune Care Vital Nu</div>
                                <div class="popular-product-price">
                                    <span>
                                        <del>₹ 1,600.00</del>
                                    </span>
                                    <br>
                                    <span>
                                        ₹ 1,449.00
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 col-lg-4 col-xl-2">
                        <div class="popular-product-card">
                            <div class="position-relative ">
                                <span class="popular-product-tag">New</span>
                                <span class="popular-product-discount">-22%</span>
                                <img src="{{ asset('assets/615U24nJ6CL._SY450_.jpg') }}" alt="Keune Haircosmetics">
                            </div>
                            <div class="popular-product-info">
                                <div class="popular-product-brand">Brand: KEUNE</div>
                                <div class="popular-product-title">Keune Haircosmetics</div>
                                <div class="popular-product-price">
                                    <span>
                                        <del>₹ 1,400.00</del>
                                    </span>
                                    <br>
                                    <span>
                                        ₹ 1,099.00
                                    </span>
                                
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4 col-lg-4 col-xl-2">
                        <div class="popular-product-card">
                            <div class="position-relative ">
                                <span class="popular-product-tag">New</span>
                                <span class="popular-product-discount">-22%</span>
                                <img src="{{ asset('assets/615U24nJ6CL._SY450_.jpg') }}" alt="Keune Haircosmetics 2">
                            </div>
                            <div class="popular-product-info">
                                <div class="popular-product-brand">Brand: KEUNE</div>
                                <div class="popular-product-title">Keune Haircosmetics</div>
                                <div class="popular-product-price">
                                    <span>
                                        <del>₹ 1,400.00</del>
                                    </span>
                                    <br>
                                    <span>
                                        ₹ 1,099.00
                                    </span>
                                
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Styles / Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        
    </body>
</html>
