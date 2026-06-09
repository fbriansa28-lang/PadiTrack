<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PadiTrack - Smart Farming System</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            background:#f8fafc;
            color:#1f2937;
            overflow-x:hidden;
        }

        a{
            text-decoration:none;
        }

        .container{
            width:88%;
            max-width:1050px;
            margin:auto;
        }

        nav{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            z-index:1000;
            background:rgba(255,255,255,.95);
            backdrop-filter:blur(12px);
            border-bottom:1px solid #e5e7eb;
        }

        .nav-content{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:10px 0;
        }

        .logo{
            display:flex;
            align-items:center;
        }

        .logo img{
            height:50px;
            width:auto;
            object-fit:contain;
        }

        .btn{
            padding:10px 20px;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            transition:.3s;
        }

        .btn-primary{
            background:#16a34a;
            color:white;
        }

        .btn-primary:hover{
            background:#15803d;
        }

        .btn-outline{
            border:2px solid #16a34a;
            color:#16a34a;
        }

        .btn-outline:hover{
            background:#16a34a;
            color:white;
        }

        .hero{
            min-height:85vh;
            display:flex;
            align-items:center;
            padding-top:90px;
            background:
            linear-gradient(
            135deg,
            rgba(22,163,74,.08),
            rgba(34,197,94,.18)
            );
        }

        .hero-grid{
            display:grid;
            grid-template-columns:1.2fr 1fr;
            gap:40px;
            align-items:center;
        }

        .badge{
            display:inline-block;
            background:#dcfce7;
            color:#166534;
            padding:8px 16px;
            border-radius:999px;
            font-size:12px;
            font-weight:600;
            margin-bottom:16px;
        }

        .hero h1{
            font-size:46px;
            font-weight:800;
            line-height:1.2;
            margin-bottom:16px;
        }

        .hero h1 span{
            color:#16a34a;
        }

        .hero p{
            font-size:15px;
            color:#6b7280;
            line-height:1.8;
            margin-bottom:25px;
        }

        .hero-buttons{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
        }

        .dashboard{
            background:white;
            border-radius:20px;
            padding:22px;
            max-width:450px;
            margin:auto;
            box-shadow:0 15px 40px rgba(0,0,0,.08);
        }

        .dashboard-top{
            display:flex;
            gap:8px;
            margin-bottom:15px;
        }

        .dot{
            width:10px;
            height:10px;
            border-radius:50%;
            background:#d1d5db;
        }

        .widget{
            background:#f0fdf4;
            border-left:5px solid #16a34a;
            padding:14px;
            border-radius:12px;
            margin-bottom:12px;
        }

        .widget h4{
            color:#166534;
            font-size:15px;
            margin-bottom:8px;
        }

        .widget p{
            color:#374151;
            font-size:13px;
            margin:0;
        }

        .stats{
            padding:70px 0;
        }

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
        }

        .stat{
            background:white;
            padding:25px;
            border-radius:16px;
            text-align:center;
            box-shadow:0 10px 25px rgba(0,0,0,.06);
        }

        .stat h2{
            font-size:32px;
            color:#16a34a;
            margin-bottom:8px;
        }

        .stat p{
            font-size:14px;
        }

        .features{
            background:white;
            padding:80px 0;
        }

        .section-title{
            text-align:center;
            margin-bottom:45px;
        }

        .section-title h2{
            font-size:34px;
            margin-bottom:10px;
        }

        .section-title p{
            font-size:15px;
            color:#6b7280;
        }

                .feature-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:18px;
        }

        .feature{
            background:#f8fafc;
            padding:24px;
            border-radius:16px;
            transition:.3s;
        }

        .feature:hover{
            transform:translateY(-6px);
        }

        .feature-icon{
            font-size:40px;
            margin-bottom:15px;
        }

        .feature h3{
            color:#16a34a;
            font-size:18px;
            margin-bottom:10px;
        }

        .feature p{
            color:#6b7280;
            font-size:14px;
            line-height:1.7;
        }

        .cta{
            padding:70px 20px;
            text-align:center;
            color:white;
            background:linear-gradient(
                135deg,
                #16a34a,
                #22c55e
            );
        }

        .cta h2{
            font-size:36px;
            margin-bottom:15px;
        }

        .cta p{
            max-width:650px;
            margin:auto;
            font-size:15px;
            line-height:1.8;
            margin-bottom:25px;
        }

        .btn-white{
            background:white;
            color:#16a34a;
        }

        footer{
            background:#111827;
            color:white;
            text-align:center;
            padding:18px;
            font-size:14px;
        }

        @media(max-width:992px){

            .hero-grid{
                grid-template-columns:1fr;
                text-align:center;
            }

            .hero-buttons{
                justify-content:center;
            }

            .hero h1{
                font-size:38px;
            }

            .stats-grid{
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:768px){

            .nav-content{
                flex-direction:column;
                gap:10px;
            }

            .logo img{
                height:42px;
            }

            .hero{
                min-height:auto;
                padding-top:120px;
                padding-bottom:60px;
            }

            .hero h1{
                font-size:30px;
            }

            .section-title h2,
            .cta h2{
                font-size:28px;
            }

            .stats-grid{
                grid-template-columns:1fr;
            }

            .dashboard{
                max-width:100%;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="container nav-content">

        <div class="logo">
            <img src="{{ asset('image/logo.png') }}" alt="PadiTrack Logo">
        </div>

        @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline">
                Login
            </a>
        @endauth

    </div>
</nav>

<section class="hero">
    <div class="container">

        <div class="hero-grid">

            <div>

                <div class="badge">
                    🌱 Platform Pertanian Digital Modern
                </div>

                <h1>
                    Tingkatkan Hasil Panen Dengan
                    <span>PadiTrack</span>
                </h1>

                <p>
                    PadiTrack membantu petani mengelola lahan,
                    mencatat aktivitas pertanian, memonitor perkembangan
                    tanaman, mengatur jadwal pemupukan, serta menganalisis
                    produktivitas panen secara digital dan terintegrasi.
                </p>

                <div class="hero-buttons">

                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                            Masuk Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            Mulai Sekarang
                        </a>
                    @endauth

                    <a href="#fitur" class="btn btn-outline">
                        Pelajari Fitur
                    </a>

                </div>

            </div>

            <div>

                <div class="dashboard">

                    <div class="dashboard-top">
                        <div class="dot"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>

                    <div class="widget">
                        <h4>🌾 Monitoring Tanaman</h4>
                        <p>
                            Memantau perkembangan tanaman dari masa
                            tanam hingga panen.
                        </p>
                    </div>

                    <div class="widget">
                        <h4>💧 Manajemen Irigasi</h4>
                        <p>
                            Mengelola kebutuhan air agar pertumbuhan
                            tanaman lebih optimal.
                        </p>
                    </div>

                    <div class="widget">
                        <h4>📊 Analisis Produktivitas</h4>
                        <p>
                            Laporan hasil panen dan performa lahan
                            secara real-time.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<section class="stats">
    <div class="container">

        <div class="stats-grid">

            <div class="stat">
                <h2>30%</h2>
                <p>Peningkatan Produktivitas</p>
            </div>

            <div class="stat">
                <h2>24/7</h2>
                <p>Pemantauan Data</p>
            </div>

            <div class="stat">
                <h2>100%</h2>
                <p>Pencatatan Digital</p>
            </div>

            <div class="stat">
                <h2>∞</h2>
                <p>Akses Kapan Saja</p>
            </div>

        </div>

    </div>
</section>

<section class="features" id="fitur">

    <div class="container">

        <div class="section-title">
            <h2>Fitur Unggulan PadiTrack</h2>
            <p>
                Dirancang khusus untuk membantu petani meningkatkan
                efisiensi dan hasil panen.
            </p>
        </div>

        <div class="feature-grid">

            <div class="feature">
                <div class="feature-icon">🌱</div>
                <h3>Monitoring Lahan</h3>
                <p>
                    Pantau kondisi lahan dan perkembangan tanaman
                    secara teratur.
                </p>
            </div>

            <div class="feature">
                <div class="feature-icon">📝</div>
                <h3>Pencatatan Aktivitas</h3>
                <p>
                    Seluruh aktivitas pertanian terdokumentasi
                    secara digital.
                </p>
            </div>

            <div class="feature">
                <div class="feature-icon">📈</div>
                <h3>Laporan Produktivitas</h3>
                <p>
                    Analisis hasil panen dan perkembangan
                    usaha tani secara terukur.
                </p>
            </div>

            <div class="feature">
                <div class="feature-icon">💧</div>
                <h3>Manajemen Irigasi</h3>
                <p>
                    Membantu mengoptimalkan penggunaan air
                    pada lahan pertanian.
                </p>
            </div>

            <div class="feature">
                <div class="feature-icon">🚜</div>
                <h3>Pengelolaan Pertanian</h3>
                <p>
                    Mengelola seluruh proses budidaya
                    dari awal hingga panen.
                </p>
            </div>

            <div class="feature">
                <div class="feature-icon">☁️</div>
                <h3>Cloud System</h3>
                <p>
                    Data tersimpan aman dan dapat diakses
                    kapan saja dan di mana saja.
                </p>
            </div>

        </div>

    </div>

</section>

<section class="cta">

    <div class="container">

        <h2>
            Wujudkan Pertanian Modern Bersama PadiTrack
        </h2>

        <p>
            Kelola lahan dengan lebih cerdas, tingkatkan
            produktivitas, dan raih hasil panen yang lebih
            maksimal melalui teknologi digital.
        </p>

        @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-white">
                Masuk Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-white">
                Mulai Sekarang
            </a>
        @endauth

    </div>

</section>

<footer>
    © {{ date('Y') }} PadiTrack - Smart Farming Management System
</footer>

</body>
</html>