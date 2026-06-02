<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Admin Panel | Choose Different - Elegant Dashboard</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8f9fc 0%, #f1f4f9 100%);
            color: #1a1e2c;
        }

        /* Modern Header Section */
        .header-section {
            background: linear-gradient(135deg, #0f1117 0%, #1a1f2e 50%, #1e2438 100%);
            color: #fff;
            padding: 3rem 0 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }

        .header-section::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -20%;
            width: 150%;
            height: 150%;
            background: radial-gradient(circle, rgba(212,175,55,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .header-section h1 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            background: linear-gradient(135deg, #FFF6E0, #D4AF37, #F7E05E);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }

        .badge-admin {
            background: rgba(212, 175, 55, 0.15);
            backdrop-filter: blur(4px);
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
            border: 1px solid rgba(212, 175, 55, 0.4);
        }

        .btn-gold-outline {
            border: 1.5px solid #D4AF37;
            background: transparent;
            color: #D4AF37;
            border-radius: 40px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: 0.25s;
            margin: 0 0.3rem;
        }

        .btn-gold-outline:hover {
            background: #D4AF37;
            color: #1a1e2c;
            transform: translateY(-2px);
        }

        .btn-danger-custom {
            border-radius: 40px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: 0.25s;
        }

        /* Products Section */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #2c241a;
            position: relative;
            display: inline-block;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #D4AF37, #F3D572);
            border-radius: 3px;
        }

        .product-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 15px 30px -12px rgba(0, 0, 0, 0.1);
            background: #ffffff;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 40px -14px rgba(0, 0, 0, 0.2);
        }

        .product-card img {
            height: 280px;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-card:hover img {
            transform: scale(1.02);
        }

        .product-card .card-body {
            background: #ffffff;
            padding: 1.2rem;
        }

        .product-card h5 {
            font-weight: 700;
            color: #2c241a;
            margin-bottom: 0;
        }

        /* Table Card Enhancement */
        .dashboard-card {
            border: none;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.08);
            background: #ffffff;
            transition: 0.2s;
        }

        .card-header-custom {
            background: linear-gradient(115deg, #ffffff, #faf7f2);
            border-bottom: 2px solid #f0e2d0;
            padding: 1.2rem 1.8rem;
        }

        .card-header-custom h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #2c241a;
            margin: 0;
        }

        .card-header-custom i {
            color: #D4AF37;
            margin-right: 10px;
        }

        .table-custom {
            margin-bottom: 0;
        }

        .table-custom thead th {
            background: #1e2438;
            color: #ffffff;
            font-weight: 600;
            border: none;
            padding: 1rem;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .table-custom tbody tr {
            transition: background 0.2s;
        }

        .table-custom tbody tr:hover {
            background: #fef9f0;
        }

        .table-custom td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #ede7dd;
            color: #2d3e50;
        }

        .badge-date {
            background: #e9ecef;
            color: #2c3e50;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Modern Footer */
        .modern-footer {
            background: #0c0e14;
            color: #e8e2d4;
            margin-top: 4rem;
            padding: 2.5rem 0 1.5rem;
            position: relative;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.4rem;
            background: linear-gradient(120deg, #F7E05E, #D4AF37);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .footer-link {
            color: #b9b3a8;
            text-decoration: none;
            transition: 0.2s;
        }

        .footer-link:hover {
            color: #D4AF37;
        }

        .copyright-bar {
            background: rgba(0, 0, 0, 0.3);
            padding: 1rem 0;
            margin-top: 1.5rem;
            border-radius: 40px;
        }

        /* stats mini */
        .stat-chip {
            background: #ffffff;
            border-radius: 60px;
            padding: 0.25rem 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #D4AF37;
            border: 1px solid #e9dbbd;
        }

        @media (max-width: 768px) {
            .header-section h1 {
                font-size: 1.8rem;
            }
            .product-card img {
                height: 200px;
            }
            .card-header-custom h4 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body>

    <!-- Header - Gorgeous Admin Section -->
    <section class="header-section">
        <div class="container">
            <div class="badge-admin">
                <i class="fas fa-crown me-2"></i> Admin Dashboard
            </div>
            <h1 class="display-5 fw-bold">
                Choose Different
            </h1>
            <p class="lead opacity-75 mb-4">
                Curated Customer Management · Elegant Oversight
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="/" class="btn btn-gold-outline">
                    <i class="fas fa-globe me-2"></i>Visit Website
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger-custom btn-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Sample Products - Modern Cards -->
    <div class="container my-5" data-aos="fade-up">
        <div class="text-center mb-5">
            <h2 class="section-title">Signature Curations</h2>
            <p class="text-muted mt-3">Exclusive preview of our standout products</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-right" data-aos-delay="100">
                <div class="card product-card shadow-sm h-100">
                    <img src="{{ asset('sample1.jpg') }}" class="card-img-top" alt="Artisan product 1">
                    <div class="card-body text-center">
                        <h5><i class="fas fa-star-of-life me-2" style="color:#D4AF37; font-size: 0.9rem;"></i> Sample Product 01</h5>
                        <p class="text-muted small mb-0">Limited Edition</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6" data-aos="fade-left" data-aos-delay="150">
                <div class="card product-card shadow-sm h-100">
                    <img src="{{ asset('sample2.jpg') }}" class="card-img-top" alt="Artisan product 2">
                    <div class="card-body text-center">
                        <h5><i class="fas fa-feather-alt me-2" style="color:#D4AF37;"></i> Sample Product 02</h5>
                        <p class="text-muted small mb-0">Handcrafted Essence</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Table with Gorgeous Styling -->
    <div class="container my-5" data-aos="fade-up" data-aos-delay="200">
        <div class="dashboard-card">
            <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h4 class="mb-0">
                    <i class="fas fa-users"></i> Customer Relations
                </h4>
                <div class="stat-chip">
                    <i class="fas fa-database me-1"></i> Total Records: {{ $customers->count() ?? 0 }}
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag me-1"></i> ID</th>
                                <th><i class="fas fa-user me-1"></i> Name</th>
                                <th><i class="fas fa-phone me-1"></i> Number</th>
                                <th><i class="fas fa-map-pin me-1"></i> Address</th>
                                <th><i class="fas fa-envelope me-1"></i> Email</th>
                                <th><i class="fas fa-pen me-1"></i> Notes</th>
                                <th><i class="fas fa-calendar-alt me-1"></i> Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                                <tr>
                                    <td class="fw-semibold">#{{ $customer->id }}</td>
                                    <td><span class="fw-medium">{{ $customer->name }}</span></td>
                                    <td>{{ $customer->number }}</td>
                                    <td class="text-secondary">{{ $customer->address }}</td>
                                    <td>{{ $customer->email ?? '<span class="text-muted fst-italic">—</span>' }}</td>
                                    <td>{{ $customer->notes ?? '<span class="text-muted fst-italic">—</span>' }}</td>
                                    <td><span class="badge-date"><i class="far fa-clock me-1"></i> {{ $customer->created_at->format('d-m-Y h:i A') }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                        <span class="fw-semibold">No customer records found</span><br>
                                        <small class="text-muted">Submissions will appear here</small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Footer with required copyright line -->
    <footer class="modern-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                    <div class="footer-brand">
                        <i class="fas fa-gem me-2"></i>Choose Different
                    </div>
                    <p class="small text-white-50 mt-2 mb-0">Curated distinction · Timeless aesthetic</p>
                </div>
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="#" class="footer-link"><i class="fas fa-info-circle me-1"></i> About</a></li>
                        <li class="list-inline-item mx-3"><a href="#" class="footer-link"><i class="fas fa-shield-alt me-1"></i> Privacy</a></li>
                        <li class="list-inline-item"><a href="#" class="footer-link"><i class="fas fa-headset me-1"></i> Support</a></li>
                    </ul>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <p class="mb-0 small">
                        <i class="fas fa-map-marker-alt me-1" style="color:#D4AF37;"></i> Hasnabad, Keranigonj, Dhaka 1310<br>
                        <i class="fas fa-phone-alt me-1" style="color:#D4AF37;"></i> 01815-490052 &nbsp;|&nbsp;
                        <i class="fas fa-envelope me-1" style="color:#D4AF37;"></i> bithyenam2010@gmail.com
                    </p>
                </div>
            </div>
            
            <!-- Divider and Copyright Section (exactly as requested) -->
            <div class="copyright-bar text-center pt-2 pb-2 mt-4">
                <div class="text-center pt-2 small text-white-50">
                    Copyright © 2026
                    <a href="https://www.web.ferdausahmed.com" target="_blank" style="color: #D4AF37; text-decoration: none; font-weight: 600;">
                        Ncloud Solution
                    </a>
                    by Ferdaus Ahmed Nasim
                </div>
                <div class="text-center mt-2">
                    <i class="fas fa-code-branch me-1 opacity-50"></i>
                    <span class="opacity-50 small">Admin dashboard — Choose Different</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            once: true,
            offset: 20
        });

        // Additional hover effect for table rows
        document.querySelectorAll('.table-custom tbody tr').forEach(row => {
            row.addEventListener('mouseenter', () => {
                row.style.transition = '0.1s';
            });
        });
    </script>
</body>

</html>