<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Choose Different | ভিন্নতা বেছে নিন - অনন্য পণ্যের সৌন্দর্য</title>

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

        /* Timer Section - Countdown Clock (Bangla) */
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
        }

        .swiper-slide:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 38px -12px rgba(0, 0, 0, 0.2);
        }

        .product-img {
            width: 100%;
            height: 320px;
            overflow: hidden;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .swiper-slide:hover .product-img img {
            transform: scale(1.05);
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
            margin: 0.5rem 0;
        }

        .original-price {
            text-decoration: line-through;
            color: #a0a0a0;
            font-size: 0.9rem;
            margin-right: 0.5rem;
        }

        .discount-badge-small {
            background: #dc3545;
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            margin-left: 0.5rem;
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

        .btn-order {
            background: #2C2C3A;
            border-radius: 40px;
            padding: 0.7rem 1.8rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-order:hover {
            background: #D4AF37;
            color: #1e1e2a;
            transform: translateY(-2px);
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
        <div class="container">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:50px; flex-wrap:wrap; min-height:100vh;">

                <!-- Left Content -->
                <div class="hero-content-modern" data-aos="fade-up" data-aos-duration="1200" style="flex:1; min-width:300px;">
                    <span class="hero-badge">
                        <i class="fas fa-gem me-2"></i> ২০২৫ থেকে · কিউরেটেড বিলাসিতা
                    </span>

                    <h1>Choose Different</h1>

                    <p class="hero-desc">
                        যেখানে স্বকীয়তা মিলিত হয় নিরবধি নকশার সাথে — আবিষ্কার করুন সেইসব পণ্য যা আপনার ভাষায় কথা বলে।
                    </p>

                    <div class="mt-4">
                        <a href="#products" class="btn btn-gold me-2 me-md-3">
                            <i class="fas fa-magic me-2"></i>পণ্য দেখুন
                        </a>

                        <a href="#contactForm" class="btn-outline-light-custom btn">
                            <i class="fas fa-pen-fancy me-2"></i>অর্ডার করুন
                        </a>
                    </div>

                    <div class="mt-5">
                        <i class="fas fa-chevron-down text-light opacity-50" style="font-size:1.8rem;"></i>
                    </div>
                </div>

                <!-- Right Logo -->
                <div style="flex:1; min-width:300px; text-align:center;" data-aos="zoom-in" data-aos-duration="1500">
                    @if(file_exists(public_path('logo.jpg')))
                        <img src="{{ asset('logo.jpg') }}" alt="Choose Different Logo" style="max-width:450px; width:100%; height:auto; border-radius:20px; filter:drop-shadow(0 0 30px rgba(255,215,0,0.4));">
                    @else
                        <div style="width:100%; max-width:400px; height:300px; background:linear-gradient(135deg,#D4AF37,#F7E05E); border-radius:20px; display:flex; align-items:center; justify-content:center; margin:0 auto;">
                            <i class="fas fa-gem fa-5x" style="color:#1e1e2a;"></i>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- DIGITAL COUNTDOWN TIMER SECTION (বাংলা) - ২৪ ঘন্টা + ২০% ছাড় -->
    <div class="timer-section" data-aos="fade-up" data-aos-duration="1000">
        <div class="container text-center">
            <div class="discount-badge" id="discountBadge">
                <i class="fas fa-tag me-2"></i> সীমিত সময়ের অফার · ২০% ছাড়
            </div>
            <h2 class="timer-title">⏳ ডিসকাউন্ট পেতে বাকি সময়</h2>
            <p class="timer-subtitle" id="timerSubtitle"><strong class="text-warning">২০% ছাড়</strong> পেতে এখনই অর্ডার করুন — সময় শেষ হলে অফার শেষ হয়ে যাবে।</p>

            <!-- কাউন্টডাউন ডিসপ্লে -->
            <div class="countdown-wrapper" id="countdownContainer">
                <div class="time-card">
                    <div class="time-number" id="days">০০</div>
                    <div class="time-label">দিন</div>
                </div>
                <div class="time-card">
                    <div class="time-number" id="hours">০০</div>
                    <div class="time-label">ঘন্টা</div>
                </div>
                <div class="time-card">
                    <div class="time-number" id="minutes">০০</div>
                    <div class="time-label">মিনিট</div>
                </div>
                <div class="time-card">
                    <div class="time-number" id="seconds">০০</div>
                    <div class="time-label">সেকেন্ড</div>
                </div>
            </div>
            <div class="offer-code" id="offerCode">
                <i class="fas fa-gift me-2"></i> ব্যবহার করুন কোড: <strong>DIFFERENT20</strong> চেকআউটে
            </div>
            <p class="mt-3 small text-white-50" id="timerFooterMsg"><i class="fas fa-stopwatch me-1"></i> ২৪ ঘন্টার কাউন্টডাউন শুরু হয়েছে — এখনই সুযোগ নিন।</p>
        </div>
    </div>

    <!-- Featured Products Carousel -->
    <div class="container mt-5 pt-4" id="products">
        <div class="section-header" data-aos="fade-up">
            <h2>স্বাক্ষর সংগ্রহ</h2>
            <div class="divider-custom"></div>
            <p>সেরা পণ্যগুলো যা স্বকীয়তাকে পুনরায় সংজ্ঞায়িত করে — প্রতিটি পণ্যের নিজস্ব গল্প আছে।</p>
        </div>

        <div class="swiper mySwiper" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper" id="productSwiperWrapper">
                <!-- Products will be dynamically populated by JavaScript -->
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
                        <h4 class="mb-0"><i class="fas fa-feather-alt me-2" style="color:#D4AF37;"></i> গ্রাহকের তথ্য ফর্ম</h4>
                        <p class="text-muted mt-1 mb-0">আপনার তথ্য শেয়ার করুন, আমরা আপনার জন্য বিশেষ অফার তৈরি করব।</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        @if (session('success'))
                            <div class="alert alert-success rounded-pill mb-4">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('customer.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">পূর্ণ নাম <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="আলেকজান্দ্রা এম." required autocomplete="name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">মোবাইল নম্বর <span class="text-danger">*</span></label>
                                    <input type="text" name="number" class="form-control" placeholder="+৮৮০ ১XXX XXXXXX" required autocomplete="tel">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-semibold">ডেলিভারি ঠিকানা <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control" rows="2" placeholder="হাসনাবাদ, কেরানীগঞ্জ, ঢাকা, ১৩১০" required></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">ইমেইল ঠিকানা</label>
                                    <input type="email" name="email" class="form-control" placeholder="hello@choosedifferent.com" autocomplete="email">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">বিশেষ নোট / পছন্দ</label>
                                    <input type="text" name="notes" class="form-control" placeholder="পছন্দের রঙ, মেটেরিয়াল ইত্যাদি">
                                </div>
                                <div class="col-12 mt-2 text-center text-md-start">
                                    <button type="submit" class="btn btn-submit px-5"><i class="fas fa-paper-plane me-2"></i> অর্ডার সংরক্ষণ করুন</button>
                                </div>
                            </div>
                        </form>
                        <div class="mt-4 small text-muted text-center">
                            <i class="fas fa-lock me-1"></i> আপনার তথ্য গোপন রাখা হবে।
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
                    <span class="badge bg-warning bg-opacity-25 text-dark px-3 py-2 rounded-pill mb-3"><i class="fas fa-hand-sparkles me-1"></i> আমাদের দর্শন</span>
                    <h2 style="font-family: 'Playfair Display';">সাধারণের বাইরে</h2>
                    <p class="lead text-muted">আমরা ট্রেন্ড অনুসরণ করি না — আমরা সেগুলো তৈরি করি। প্রতিটি পণ্য আপনার স্বকীয়তার এক অনন্য প্রকাশ।</p>
                    <p class="text-secondary">ঢাকায় অবস্থিত, বিশ্বব্যাপী অনুপ্রেরণায় 'চুজ ডিফারেন্ট' নিয়ে আসে বিরল কালেকশন এবং কারিগরি গুণমান, যারা ভিন্ন হতে চান তাদের জন্য।</p>
                    <div class="mt-3">
                        <i class="fas fa-map-pin text-gold me-1" style="color:#D4AF37;"></i> <span class="fw-semibold">হাসনাবাদ, কেরানীগঞ্জ, ঢাকা ১৩১০</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <div class="bg-white p-4 shadow-sm rounded-4" style="border-radius: 48px; background: #fef6ec;">
                    <i class="fas fa-quote-right fa-3x mb-3 opacity-25" style="color:#b18647;"></i>
                    <p class="fst-italic fs-5">"নকশা হলো সেই জায়গা যেখানে অভিপ্রায় আবেগের সাথে মিলিত হয় — ভিন্ন বেছে নিন, নিজেকে বেছে নিন।"</p>
                    <hr class="w-25 mx-auto">
                    <p class="small">— প্রতিষ্ঠাতা, চুজ ডিফারেন্ট</p>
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
                    <p class="text-white-50 mt-2">সীমানা পেরিয়ে সংগ্রহ — প্রতিটি বিস্তারিত আপনার পরিচয়ের প্রতিধ্বনি করে।</p>
                    <div class="mt-3">
                        <p class="mb-1"><i class="fas fa-map-marker-alt me-2" style="color:#D4AF37;"></i> হাসনাবাদ, কেরানীগঞ্জ, ঢাকা, ১৩১০</p>
                        <p class="mb-1"><i class="fas fa-phone-alt me-2" style="color:#D4AF37;"></i> ০১৮১৫-৪৯০০৫২</p>
                        <p class="mb-0"><i class="fas fa-envelope me-2" style="color:#D4AF37;"></i> bithyenam2010@gmail.com</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-semibold">এক্সপ্লোর করুন</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-white-50 hover-link">নতুন আগমন</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-white-50 hover-link">সীমিত সংস্করণ</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-white-50 hover-link">লুকবুক</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5 class="fw-semibold">সংযোগ করুন</h5>
                    <div class="d-flex justify-content-center justify-content-md-start mt-2">
                        <a href="https://www.facebook.com/profile.php?id=61586137247569" target="_blank" class="social-icon-gold me-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.facebook.com/messages/t/61586137247569" target="_blank" class="social-icon-gold">
                            <i class="fab fa-facebook-messenger"></i>
                        </a>
                    </div>
                    <p class="mt-3 small text-white-50">দৈনন্দিন অনুপ্রেরণার জন্য ফলো করুন।</p>
                </div>
            </div>
            <hr class="mt-4 opacity-25">
            <div class="text-center pt-3 small text-white-50">
                কপিরাইট © ২০২৬
                <a href="https://www.web.ferdausahmed.com" target="_blank" style="color:#D4AF37;">
                    এনক্লাউড সলিউশন
                </a>
                — ফেরদৌস আহমেদ নাসিম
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

        // Product Data with dynamic image URLs (using asset() helper in JS via Laravel)
        const products = [
            { name: "প্রিমিয়াম কালেকশন ১", image: "{{ asset('1.jpg') }}" },
            { name: "প্রিমিয়াম কালেকশন ২", image: "{{ asset('2.jpg') }}" },
            { name: "প্রিমিয়াম কালেকশন ৩", image: "{{ asset('3.jpg') }}" },
            { name: "প্রিমিয়াম কালেকশন ৪", image: "{{ asset('4.jpg') }}" },
            { name: "প্রিমিয়াম কালেকশন ৫", image: "{{ asset('5.jpg') }}" },
            { name: "প্রিমিয়াম কালেকশন ৬", image: "{{ asset('6.jpg') }}" },
            { name: "প্রিমিয়াম কালেকশন ৭", image: "{{ asset('7.jpg') }}" },
            { name: "প্রিমিয়াম কালেকশন ৮", image: "{{ asset('8.jpg') }}" },
            { name: "প্রিমিয়াম কালেকশন ৯", image: "{{ asset('9.jpg') }}" }
        ];

        const DISCOUNT_PERCENT = 20;
        let isDiscountActive = true;
        let targetTime = null;
        let swiperInstance = null;

        // Initialize target time (24 hours from now)
        function initTargetTime() {
            const now = new Date();
            targetTime = new Date(now.getTime() + 24 * 60 * 60 * 1000);
        }

        // Render products based on discount status
        function renderProducts() {
            const wrapper = document.getElementById('productSwiperWrapper');
            if (!wrapper) return;

            wrapper.innerHTML = '';

            products.forEach(product => {
                const slide = document.createElement('div');
                slide.className = 'swiper-slide';
                
                // Check if image exists, if not show a placeholder
                const imageHtml = product.image && product.image !== '{{ asset('') }}' ? 
                    `<img src="${product.image}" alt="${product.name}" onerror="this.src='https://placehold.co/600x400?text=No+Image'">` :
                    `<div style="width:100%;height:320px;background:linear-gradient(135deg,#e9e1d4,#d4c5b0);display:flex;align-items:center;justify-content:center;"><i class="fas fa-image fa-4x" style="color:#a58254;"></i></div>`;
                
                slide.innerHTML = `
                    <div class="product-img">
                        ${imageHtml}
                    </div>
                    <div class="product-card-body text-center">
                        <h5>${product.name}</h5>
                        <div class="mt-3">
                            <a href="#contactForm" class="btn-order">
                                <i class="fas fa-shopping-cart me-2"></i>অর্ডার করুন
                            </a>
                        </div>
                    </div>
                `;
                wrapper.appendChild(slide);
            });

            // Reinitialize swiper if it exists
            if (swiperInstance) {
                swiperInstance.update();
            }
        }

        // Update timer and discount status
        function updateTimerAndDiscount() {
            if (!targetTime) {
                initTargetTime();
            }

            const current = new Date();
            const difference = targetTime - current;

            if (difference <= 0) {
                // Timer expired - DISCOUNT OFF
                if (isDiscountActive === true) {
                    isDiscountActive = false;
                    // Update UI elements to show discount ended
                    const discountBadge = document.getElementById('discountBadge');
                    const timerSubtitle = document.getElementById('timerSubtitle');
                    const offerCode = document.getElementById('offerCode');
                    const timerFooterMsg = document.getElementById('timerFooterMsg');

                    if (discountBadge) {
                        discountBadge.innerHTML = '<i class="fas fa-clock me-2"></i> অফার শেষ হয়েছে';
                        discountBadge.style.background = 'linear-gradient(105deg, #6c757d, #495057)';
                    }
                    if (timerSubtitle) {
                        timerSubtitle.innerHTML = '<strong class="text-warning">অফার শেষ!</strong> নতুন অফারের জন্য সাথে থাকুন।';
                    }
                    if (offerCode) {
                        offerCode.innerHTML = '<i class="fas fa-hourglass-end me-2"></i> ডিসকাউন্ট কোড মেয়াদ উত্তীর্ণ';
                        offerCode.style.opacity = '0.7';
                    }
                    if (timerFooterMsg) {
                        timerFooterMsg.innerHTML = '<i class="fas fa-info-circle me-1"></i> ২৪ ঘন্টা শেষ — আগামী অফার শীঘ্রই আসছে।';
                    }
                }

                // Display zeros on timer
                document.getElementById('days').innerText = '০০';
                document.getElementById('hours').innerText = '০০';
                document.getElementById('minutes').innerText = '০০';
                document.getElementById('seconds').innerText = '০০';
                return;
            }

            // Discount is active - update UI if it was inactive before
            if (isDiscountActive === false) {
                isDiscountActive = true;
                const discountBadge = document.getElementById('discountBadge');
                if (discountBadge && discountBadge.innerHTML.includes('অফার শেষ')) {
                    discountBadge.innerHTML = '<i class="fas fa-tag me-2"></i> সীমিত সময়ের অফার · ২০% ছাড়';
                    discountBadge.style.background = 'linear-gradient(105deg, #D4AF37, #F7E05E)';
                }
                const timerSubtitle = document.getElementById('timerSubtitle');
                if (timerSubtitle) {
                    timerSubtitle.innerHTML = '<strong class="text-warning">২০% ছাড়</strong> পেতে এখনই অর্ডার করুন — সময় শেষ হলে অফার শেষ হয়ে যাবে।';
                }
                const offerCode = document.getElementById('offerCode');
                if (offerCode) {
                    offerCode.innerHTML = '<i class="fas fa-gift me-2"></i> ব্যবহার করুন কোড: <strong>DIFFERENT20</strong> চেকআউটে';
                    offerCode.style.opacity = '1';
                }
                const timerFooterMsg = document.getElementById('timerFooterMsg');
                if (timerFooterMsg) {
                    timerFooterMsg.innerHTML = '<i class="fas fa-stopwatch me-1"></i> ২৪ ঘন্টার কাউন্টডাউন শুরু হয়েছে — এখনই সুযোগ নিন।';
                }
            }

            // Calculate time remaining
            const days = Math.floor(difference / (1000 * 60 * 60 * 24));
            const hours = Math.floor((difference % (86400000)) / (3600000));
            const minutes = Math.floor((difference % 3600000) / 60000);
            const seconds = Math.floor((difference % 60000) / 1000);

            document.getElementById('days').innerText = days.toString().padStart(2, '0');
            document.getElementById('hours').innerText = hours.toString().padStart(2, '0');
            document.getElementById('minutes').innerText = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').innerText = seconds.toString().padStart(2, '0');
        }

        // Initialize the countdown and products
        function initCountdown() {
            initTargetTime();
            renderProducts();
            updateTimerAndDiscount();
            setInterval(updateTimerAndDiscount, 1000);
        }

        // Initialize Swiper after products are rendered
        function initSwiper() {
            swiperInstance = new Swiper(".mySwiper", {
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
        }

        // Start everything
        initCountdown();

        // Wait for DOM to fully load for Swiper
        setTimeout(() => {
            if (typeof Swiper !== 'undefined') {
                initSwiper();
            }
        }, 200);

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
