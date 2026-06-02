<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Choose Different | Curated Essence of Distinction</title>

    <!-- Google Fonts (Modern & Elegant) -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Swiper JS (for product carousel) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #fefaf5;
            color: #1e1e2a;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        .logo-text,
        .hero-subtitle {
            font-family: 'Playfair Display', serif;
        }

        /* Custom gradient background for hero section */
        .hero-gorgeous {
            position: relative;
            min-height: 100vh;
            background: linear-gradient(135deg, #0a0c1a 0%, #1a1f2e 50%, #2a2b3c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* animated particles / abstract shapes */
        .hero-gorgeous::before {
            content: "";
            position: absolute;
            width: 200%;
            height: 200%;
            top: -50%;
            left: -50%;
            background: radial-gradient(circle at 30% 40%, rgba(255, 215, 150, 0.08) 0%, rgba(255, 120, 80, 0.02) 80%);
            animation: slowShift 28s infinite alternate;
            pointer-events: none;
        }

        @keyframes slowShift {
            0% {
                transform: translate(0%, 0%) rotate(0deg);
            }

            100% {
                transform: translate(3%, 3%) rotate(2deg);
            }
        }

        .hero-content-modern {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 2rem;
            max-width: 900px;
            backdrop-filter: blur(2px);
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 245, 0.12);
            backdrop-filter: blur(8px);
            padding: 0.5rem 1.5rem;
            border-radius: 60px;
            font-size: 0.9rem;
            letter-spacing: 1px;
            font-weight: 500;
            color: #f3e9ce;
            border: 1px solid rgba(255, 215, 150, 0.4);
            margin-bottom: 1.8rem;
        }

        .hero-content-modern h1 {
            font-size: 5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #FFF6E0, #FFD89A, #E3C98F);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            text-shadow: 0 2px 15px rgba(0, 0, 0, 0.2);
            letter-spacing: -0.02em;
        }

        .hero-desc {
            font-size: 1.3rem;
            color: rgba(255, 248, 225, 0.85);
            margin: 1.5rem 0;
            font-weight: 400;
        }

        .btn-gold {
            background: linear-gradient(105deg, #D4AF37, #F7E05E);
            border: none;
            padding: 1rem 2.4rem;
            font-weight: 700;
            color: #1e1e2a;
            border-radius: 48px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
            font-size: 1.1rem;
        }

        .btn-gold:hover {
            transform: translateY(-4px);
            background: linear-gradient(105deg, #EAC43D, #FFEC80);
            color: #000;
            box-shadow: 0 18px 28px -8px rgba(0, 0, 0, 0.3);
        }

        .btn-outline-light-custom {
            border: 1.5px solid rgba(255, 215, 150, 0.7);
            background: transparent;
            padding: 1rem 2rem;
            border-radius: 48px;
            font-weight: 600;
            color: #FFE8BE;
            margin-left: 1rem;
            transition: 0.25s;
        }

        .btn-outline-light-custom:hover {
            background: rgba(255, 215, 150, 0.2);
            color: #fff;
            border-color: #FFD966;
        }

        /* Timer Section - Countdown Clock */
        .timer-section {
            background: linear-gradient(135deg, #1e1a2f 0%, #2a2438 100%);
            padding: 3rem 1.5rem;
            margin: 0;
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(212, 175, 55, 0.3);
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }

        .timer-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(212, 175, 55, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .discount-badge {
            display: inline-block;
            background: linear-gradient(105deg, #D4AF37, #F7E05E);
            padding: 0.6rem 1.8rem;
            border-radius: 60px;
            font-weight: 800;
            font-size: 1.2rem;
            color: #1e1e2a;
            margin-bottom: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            letter-spacing: 1px;
        }

        .timer-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #fff;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .timer-subtitle {
            color: rgba(255, 245, 215, 0.85);
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }

        .countdown-wrapper {
            display: flex;
            justify-content: center;
            gap: 1.2rem;
            flex-wrap: wrap;
        }

        .time-card {
            background: rgba(10, 12, 26, 0.7);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 1.2rem 1rem;
            min-width: 100px;
            text-align: center;
            border: 1px solid rgba(212, 175, 55, 0.4);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
        }

        .time-card:hover {
            transform: translateY(-5px);
            border-color: #D4AF37;
        }

        .time-number {
            font-size: 2.8rem;
            font-weight: 800;
            font-family: 'Inter', monospace;
            background: linear-gradient(135deg, #FFE6B0, #D4AF37);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            line-height: 1;
        }

        .time-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            color: #c9b37c;
            margin-top: 0.5rem;
        }

        .offer-code {
            background: rgba(0, 0, 0, 0.4);
            display: inline-block;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            color: #F7E05E;
            letter-spacing: 1px;
            margin-top: 1.8rem;
            border: 1px dashed #D4AF37;
        }

        @media (max-width: 576px) {
            .time-card {
                min-width: 70px;
                padding: 0.8rem 0.5rem;
            }

            .time-number {
                font-size: 1.8rem;
            }

            .timer-title {
                font-size: 1.4rem;
            }
        }

        /* Section headers */
        .section-header {
            text-align: center;
            margin-bottom: 3.5rem;
        }

        .section-header h2 {
            font-size: 2.7rem;
            font-weight: 700;
            position: relative;
            display: inline-block;
            background: linear-gradient(120deg, #2A2A35, #5E4B3C);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .section-header p {
            color: #6b5a4b;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0.8rem auto 0;
        }

        .divider-custom {
            width: 70px;
            height: 3px;
            background: linear-gradient(90deg, #D4AF37, #F3D572);
            margin: 1rem auto;
            border-radius: 4px;
        }

        /* Product Swiper Styles */
        .swiper {
            width: 100%;
            padding: 30px 0 50px;
        }

        .swiper-slide {
            background: #ffffff;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            backdrop-filter: blur(2px);
        }

        .swiper-slide:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 38px -12px rgba(0, 0, 0, 0.2);
        }

        .product-img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .swiper-slide:hover .product-img {
            transform: scale(1.02);
        }

        .product-card-body {
            padding: 1.8rem 1.2rem;
            text-align: center;
            background: #fff;
        }

        .product-card-body h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 0.4rem;
        }

        .price-tag {
            color: #B97F44;
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 1.2rem;
        }

        /* Form Elegant card */
        .form-card {
            background: #ffffff;
            border-radius: 48px;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.1);
            transition: 0.2s;
            border: none;
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(115deg, #f9f3e8, #fff5ea);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #f0e2d0;
        }

        .form-header h4 {
            font-weight: 700;
            color: #2e241f;
        }

        .form-control,
        .form-select {
            border-radius: 28px;
            padding: 0.75rem 1.2rem;
            border: 1px solid #e9dfd3;
            background: #FEFAF5;
            transition: 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.2);
        }

        .btn-submit {
            background: #2C2C3A;
            border-radius: 40px;
            padding: 0.8rem 1.8rem;
            font-weight: 600;
            border: none;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #D4AF37;
            color: #1e1e2a;
            transform: translateY(-2px);
        }

        /* Footer modern */
        footer {
            background: #0f1117;
            color: #f1ede8;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
            position: relative;
        }

        .social-icon-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            background: rgba(212, 175, 55, 0.12);
            border-radius: 60px;
            margin: 0 8px;
            transition: 0.25s;
            font-size: 1.6rem;
            color: #e6c87e;
            text-decoration: none;
        }

        .social-icon-gold:hover {
            background: #D4AF37;
            color: #0f1117;
            transform: translateY(-6px);
        }

        #goTopBtn {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 999;
            display: none;
            border: none;
            width: 52px;
            height: 52px;
            border-radius: 60px;
            background: #D4AF37;
            color: #1a1a2a;
            font-size: 1.4rem;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.2);
            transition: 0.2s;
        }

        #goTopBtn:hover {
            background: #f8de7e;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .hero-content-modern h1 {
                font-size: 2.8rem;
            }

            .btn-outline-light-custom {
                margin-left: 0;
                margin-top: 1rem;
            }

            .hero-desc {
                font-size: 1rem;
            }

            .section-header h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>

    <!-- Hero Section - Glamorous & Different -->
    <div class="hero-gorgeous">
        <div class="hero-content-modern" data-aos="fade-up" data-aos-duration="1200">
            <span class="hero-badge"><i class="fas fa-gem me-2"></i> Since 2025 · Curated Luxury</span>
            <h1>Choose Different</h1>
            <p class="hero-desc">Where individuality meets timeless design — discover pieces that speak your language.
            </p>
            <div class="mt-4">
                <a href="#products" class="btn btn-gold me-2 me-md-3"><i class="fas fa-magic me-2"></i>Explore
                    Collection</a>
                <a href="#contactForm" class="btn-outline-light-custom btn"><i class="fas fa-pen-fancy me-2"></i>Reserve
                    Your Piece</a>
            </div>
            <div class="mt-5">
                <i class="fas fa-chevron-down text-light opacity-50 animate-bounce" style="font-size: 1.8rem;"></i>
            </div>
        </div>
    </div>

    <!-- DIGITAL COUNTDOWN TIMER SECTION - 24 HOURS REMAINING + 20% DISCOUNT -->
    <div class="timer-section" data-aos="fade-up" data-aos-duration="1000">
        <div class="container text-center">
            <div class="discount-badge">
                <i class="fas fa-tag me-2"></i> LIMITED FLASH SALE · 20% OFF
            </div>
            <h2 class="timer-title">⏳ Time Remaining for Exclusive Discount</h2>
            <p class="timer-subtitle">Grab your curated piece with <strong class="text-warning">20% off</strong> — offer ends when the clock hits zero.</p>
            
            <!-- Countdown Display -->
            <div class="countdown-wrapper" id="countdownContainer">
                <div class="time-card">
                    <div class="time-number" id="days">00</div>
                    <div class="time-label">Days</div>
                </div>
                <div class="time-card">
                    <div class="time-number" id="hours">00</div>
                    <div class="time-label">Hours</div>
                </div>
                <div class="time-card">
                    <div class="time-number" id="minutes">00</div>
                    <div class="time-label">Minutes</div>
                </div>
                <div class="time-card">
                    <div class="time-number" id="seconds">00</div>
                    <div class="time-label">Seconds</div>
                </div>
            </div>
            <div class="offer-code">
                <i class="fas fa-gift me-2"></i> Use code: <strong>DIFFERENT20</strong> at checkout
            </div>
            <p class="mt-3 small text-white-50"><i class="fas fa-stopwatch me-1"></i> Countdown starts from 24h — act now, elegance awaits.</p>
        </div>
    </div>

    <!-- Featured Products Carousel (Gorgeous swiper) -->
    <div class="container mt-5 pt-4" id="products">
        <div class="section-header" data-aos="fade-up">
            <h2>Signature Edits</h2>
            <div class="divider-custom"></div>
            <p>Curated artifacts that redefine distinction — each piece tells a story.</p>
        </div>

        <div class="swiper mySwiper" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper">
                <!-- Product 1 -->
                <div class="swiper-slide">
                    <div class="product-img"
                        style="background: #e9e1d4; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #a58254;">
                        <i class="fas fa-watch"></i>
                    </div>
                    <div class="product-card-body">
                        <h5>Onyx Chronograph</h5>
                        <p class="text-muted small">Midnight black · Swiss movement</p>
                        <span class="price-tag"><del class="text-muted small me-2">$236</del> $189</span>
                        <span class="badge bg-danger ms-2 rounded-pill">-20%</span>
                    </div>
                </div>
                <!-- Product 2 -->
                <div class="swiper-slide">
                    <div class="product-img"
                        style="background: #f2e3cf; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #bc8f5a;">
                        <i class="fas fa-bag-shopping"></i>
                    </div>
                    <div class="product-card-body">
                        <h5>Saffiano Leather Tote</h5>
                        <p class="text-muted small">Handcrafted · timeless shape</p>
                        <span class="price-tag"><del class="text-muted small me-2">$344</del> $275</span>
                        <span class="badge bg-danger ms-2 rounded-pill">-20%</span>
                    </div>
                </div>
                <!-- Product 3 -->
                <div class="swiper-slide">
                    <div class="product-img"
                        style="background: #dad1c2; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #c2a156;">
                        <i class="fas fa-glasses"></i>
                    </div>
                    <div class="product-card-body">
                        <h5>Optic Frame "Eclipse"</h5>
                        <p class="text-muted small">Hand-polished acetate</p>
                        <span class="price-tag"><del class="text-muted small me-2">$199</del> $159</span>
                        <span class="badge bg-danger ms-2 rounded-pill">-20%</span>
                    </div>
                </div>
                <!-- Product 4 -->
                <div class="swiper-slide">
                    <div class="product-img"
                        style="background: #e7dfd1; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #b4813a;">
                        <i class="fas fa-couch"></i>
                    </div>
                    <div class="product-card-body">
                        <h5>Velvet Statement Pillow</h5>
                        <p class="text-muted small">Limited edition texture</p>
                        <span class="price-tag"><del class="text-muted small me-2">$111</del> $89</span>
                        <span class="badge bg-danger ms-2 rounded-pill">-20%</span>
                    </div>
                </div>
                <!-- Product 5 -->
                <div class="swiper-slide">
                    <div class="product-img"
                        style="background: #f1eadf; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #b17e48;">
                        <i class="fas fa-ring"></i>
                    </div>
                    <div class="product-card-body">
                        <h5>Twist Gold Ring</h5>
                        <p class="text-muted small">18k gold plated · raw elegance</p>
                        <span class="price-tag"><del class="text-muted small me-2">$263</del> $210</span>
                        <span class="badge bg-danger ms-2 rounded-pill">-20%</span>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>

    <!-- Customer Form - Luxurious & Clean -->
    <div class="container my-5" id="contactForm">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up" data-aos-duration="800">
                <div class="form-card">
                    <div class="form-header">
                        <h4 class="mb-0"><i class="fas fa-feather-alt me-2" style="color:#D4AF37;"></i> Become an
                            insider</h4>
                        <p class="text-muted mt-1 mb-0">Share your details, and we'll curate exclusive offers just for
                            you.</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        @if (session('success'))
                            <div class="alert alert-success rounded-pill mb-4">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form action="/customer-store" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Full name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Alexandra M." required autocomplete="name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Phone number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="number" class="form-control"
                                        placeholder="+880 1XXX XXXXXX" required autocomplete="tel">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-semibold">Delivery address <span
                                            class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control" rows="2" placeholder="Hasnabad, Keranigonj, Dhaka, 1310"
                                        required></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Email address</label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="hello@choosedifferent.com" autocomplete="email">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Special notes / preferences</label>
                                    <input type="text" name="notes" class="form-control"
                                        placeholder="Preferred material, color, etc.">
                                </div>
                                <div class="col-12 mt-2 text-center text-md-start">
                                    <button type="submit" class="btn btn-submit px-5"><i
                                            class="fas fa-paper-plane me-2"></i> Reserve & Connect</button>
                                </div>
                            </div>
                        </form>
                        <div class="mt-4 small text-muted text-center">
                            <i class="fas fa-lock me-1"></i> Your details are kept confidential.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Story Section -->
    <div class="container mb-5" data-aos="fade-up">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <div class="p-3 p-md-4">
                    <span class="badge bg-warning bg-opacity-25 text-dark px-3 py-2 rounded-pill mb-3"><i
                            class="fas fa-hand-sparkles me-1"></i> Our Philosophy</span>
                    <h2 style="font-family: 'Playfair Display';">Beyond Ordinary</h2>
                    <p class="lead text-muted">We don't follow trends — we craft meaningful artifacts that celebrate
                        your individuality. Every product is a manifesto of choice.</p>
                    <p class="text-secondary">Rooted in Dhaka, with global inspiration, 'Choose Different' brings rare
                        finds and artisan quality directly to those who dare to be distinct.</p>
                    <div class="mt-3">
                        <i class="fas fa-map-pin text-gold me-1" style="color:#D4AF37;"></i> <span
                            class="fw-semibold">Hasnabad, Keranigonj, Dhaka 1310</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <div class="bg-white p-4 shadow-sm rounded-4" style="border-radius: 48px; background: #fef6ec;">
                    <i class="fas fa-quote-right fa-3x mb-3 opacity-25" style="color:#b18647;"></i>
                    <p class="fst-italic fs-5">"Design is where intention meets emotion — choose different, choose
                        yourself."</p>
                    <hr class="w-25 mx-auto">
                    <p class="small">— Founder, Choose Different</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer with social links and address -->
    <footer>
        <div class="container">
            <div class="row gy-4 text-center text-md-start">
                <div class="col-md-5">
                    <h3 class="fw-bold" style="font-family: 'Playfair Display';">Choose Different</h3>
                    <p class="text-white-50 mt-2">Curation beyond the expected — where every detail echoes your
                        identity.</p>
                    <div class="mt-3">
                        <p class="mb-1"><i class="fas fa-map-marker-alt me-2" style="color:#D4AF37;"></i> Hasnabad,
                            Keranigonj, Dhaka, 1310</p>
                        <p class="mb-1"><i class="fas fa-phone-alt me-2" style="color:#D4AF37;"></i> 01815-490052
                        </p>
                        <p class="mb-0"><i class="fas fa-envelope me-2" style="color:#D4AF37;"></i>
                            bithyenam2010@gmail.com</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-semibold">Explore</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#"
                                class="text-decoration-none text-white-50 hover-link">New Arrivals</a></li>
                        <li class="mb-2"><a href="#"
                                class="text-decoration-none text-white-50 hover-link">Limited Editions</a></li>
                        <li class="mb-2"><a href="#"
                                class="text-decoration-none text-white-50 hover-link">Lookbook</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5 class="fw-semibold">Connect</h5>
                    <div class="d-flex justify-content-center justify-content-md-start mt-2">
                        <a href="https://www.facebook.com/profile.php?id=61586137247569&rdid=3FifsvpM7OT0kJye&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F1bEfSfJJzR%2F#"
                            target="_blank" class="social-icon-gold me-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.facebook.com/messages/t/61586137247569" target="_blank"
                            class="social-icon-gold">
                            <i class="fab fa-facebook-messenger"></i>
                        </a>
                    </div>
                    <p class="mt-3 small text-white-50">Follow for daily inspiration & drops.</p>
                </div>
            </div>
            <hr class="mt-4 opacity-25">
            <div class="text-center pt-3 small text-white-50">
                Copyright © 2026
                <a href="https://www.web.ferdausahmed.com" target="_blank" style="color:#D4AF37;">
                    Ncloud Solution
                </a>
                by Ferdaus Ahmed Nasim
            </div>
        </div>
    </footer>

    <!-- Go To Top Button -->
    <button id="goTopBtn"><i class="fas fa-arrow-up"></i></button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 900,
            once: true,
            offset: 80
        });

        // ========== DIGITAL COUNTDOWN TIMER (24 HOURS FROM PAGE LOAD) ==========
        function startCountdown() {
            // Set target: 24 hours from now
            const now = new Date();
            const targetTime = new Date(now.getTime() + 24 * 60 * 60 * 1000);
            
            function updateTimer() {
                const current = new Date();
                const difference = targetTime - current;
                
                if (difference <= 0) {
                    // Timer expired
                    document.getElementById('days').innerText = '00';
                    document.getElementById('hours').innerText = '00';
                    document.getElementById('minutes').innerText = '00';
                    document.getElementById('seconds').innerText = '00';
                    // Optionally change message
                    const container = document.getElementById('countdownContainer');
                    if(container) {
                        const expiredMsg = document.createElement('div');
                        expiredMsg.className = 'alert alert-warning mt-3';
                        expiredMsg.innerHTML = '<i class="fas fa-hourglass-end me-2"></i> Offer expired! But new surprises await. Stay tuned.';
                        if(!document.querySelector('.expired-marker')) {
                            expiredMsg.classList.add('expired-marker');
                            container.parentNode.insertBefore(expiredMsg, container.nextSibling);
                        }
                    }
                    return;
                }
                
                const days = Math.floor(difference / (1000 * 60 * 60 * 24));
                const hours = Math.floor((difference % (86400000)) / (3600000));
                const minutes = Math.floor((difference % 3600000) / 60000);
                const seconds = Math.floor((difference % 60000) / 1000);
                
                document.getElementById('days').innerText = days.toString().padStart(2, '0');
                document.getElementById('hours').innerText = hours.toString().padStart(2, '0');
                document.getElementById('minutes').innerText = minutes.toString().padStart(2, '0');
                document.getElementById('seconds').innerText = seconds.toString().padStart(2, '0');
            }
            
            updateTimer();
            const intervalId = setInterval(updateTimer, 1000);
            // optional: store interval if needed, but fine
        }
        
        startCountdown();

        // Swiper product carousel
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                640: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30
                }
            }
        });

        // Go to top button
        const goTopBtn = document.getElementById('goTopBtn');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                goTopBtn.style.display = 'flex';
                goTopBtn.style.alignItems = 'center';
                goTopBtn.style.justifyContent = 'center';
            } else {
                goTopBtn.style.display = 'none';
            }
        });
        goTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Hover effect for footer links 
        document.querySelectorAll('.hover-link').forEach(link => {
            link.addEventListener('mouseenter', e => e.target.style.color = '#D4AF37');
            link.addEventListener('mouseleave', e => e.target.style.color = 'rgba(255,255,255,0.5)');
        });
    </script>
</body>

</html>