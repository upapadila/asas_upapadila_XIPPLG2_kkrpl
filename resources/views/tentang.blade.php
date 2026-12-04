
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Website PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: white;
            color: #111;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            height: 65px;
            background-color: #07577e;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 19px;
            font-weight: bold;
        }

        .logo svg {
            width: 30px;
            height: 30px;
            stroke: white;
            fill: none;
            stroke-width: 2;
        }

        .nav-menu {
            display: flex;
            gap: 35px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .nav-menu a:hover {
            color: #80c5e3;
        }

        /* DASHBOARD */
        .dashboard {
            max-width: 950px;
            min-height: 310px;
            margin: auto;
            padding: 30px 20px;
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 50px;
        }

        .hero-text {
            width: 280px;
        }

        .hero-text h2 {
            font-size: 22px;
            margin-bottom: 18px;
        }

        .hero-text p {
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .btn {
            display: inline-block;
            background-color: #07577e;
            color: white;
            text-decoration: none;
            padding: 9px 17px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .btn:hover {
            background-color: #003d5b;
        }

        .laptop svg {
            width: 150px;
            height: 120px;
        }

        /* KARTU DASHBOARD */
        .feature-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 700px;
            margin: 25px auto 0;
        }

        .feature-card {
            background-color: #80c5e3;
            border-radius: 11px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 75px;
        }

        .feature-icon {
            font-size: 25px;
            color: #07577e;
        }

        .feature-card h4 {
            font-size: 13px;
            margin-bottom: 5px;
        }

        .feature-card p {
            font-size: 10px;
            line-height: 1.4;
        }

        /* ABOUT */
        .about {
            max-width: 950px;
            min-height: 350px;
            margin: 0 auto;
            padding: 30px 20px;
            scroll-margin-top: 80px;
        }

        .about-content {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
        }

        .about-text {
            width: 320px;
        }

        .about-text h2 {
            font-size: 21px;
            margin-bottom: 10px;
        }

        .about-text > p {
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .visi-misi {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .visi-card {
            background-color: #80c5e3;
            padding: 13px;
            border-radius: 10px;
        }

        .visi-card h4 {
            font-size: 12px;
            margin-bottom: 8px;
        }

        .visi-card p {
            font-size: 10px;
            line-height: 1.5;
        }

        .computer svg {
            width: 160px;
            height: 150px;
        }

        /* FOOTER */
        footer {
            background-color: #07577e;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .navbar {
                padding: 0 12px;
                height: 60px;
            }

            .logo {
                font-size: 16px;
                gap: 6px;
            }

            .nav-menu {
                gap: 12px;
            }

            .nav-menu a {
                font-size: 11px;
            }

            .hero {
                gap: 10px;
            }

            .hero-text {
                width: 60%;
            }

            .hero-text h2 {
                font-size: 18px;
            }

            .laptop svg {
                width: 110px;
            }

            .feature-container {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .about-content {
                flex-direction: column;
                gap: 20px;
            }

            .about-text {
                width: 100%;
            }

            .computer svg {
                width: 140px;
            }

            .about {
                padding-top: 40px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            <svg viewBox="0 0 24 24">
                <rect x="2" y="3" width="20" height="14"/>
                <path d="M8 21h8M12 17v4"/>
            </svg>
            <span>PPLG</span>
        </div>

        <div class="nav-menu">
            <a href="{{ route('pplg.dashboard') }}">Dashboard</a>
            <a href="{{ route('data-guru.index') }}">Data Guru</a>
            <a href="#about">About</a>
        </div>

    </nav>


    <!-- DASHBOARD -->
    <section class="dashboard">

        <div class="hero">

            <div class="hero-text">

                <h2>Dashboard PPLG</h2>

                <p>
                    selamat datang di jurusan
                    pengembangan perangkat lunak dan gim!
                </p>

                <a href="#about" class="btn">
                    pelajari lebih lanjut →
                </a>

            </div>

            <!-- ILUSTRASI LAPTOP -->
            <div class="laptop">

                <svg viewBox="0 0 180 130">
                    <path d="M48 15 L125 20 L112 91 L31 86 Z"
                        fill="#333" stroke="#222" stroke-width="3"/>

                    <path d="M54 21 L119 25 L107 82 L41 79 Z"
                        fill="#9db5ae" stroke="#555" stroke-width="2"/>

                    <path d="M31 86 L112 91 L143 105
                        Q149 108 143 110 L22 103
                        Q14 101 22 97 Z"
                        fill="#bbb" stroke="#555" stroke-width="2"/>
                </svg>

            </div>

        </div>


        <!-- FITUR -->
        <div class="feature-container">

            <div class="feature-card">
                <div class="feature-icon">◉</div>

                <div>
                    <h4>Profil Jurusan</h4>
                    <p>
                        PPLG adalah pemrograman
                        dan teknologi
                    </p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">▣</div>

                <div>
                    <h4>Laboratorium</h4>
                    <p>
                        Lab komputer lengkap
                        dan modern
                    </p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">★</div>

                <div>
                    <h4>Fasilitas</h4>
                    <p>
                        komputer, internet dan
                        proyektor
                    </p>
                </div>
            </div>

        </div>

    </section>


    <!-- ABOUT -->
    <section class="about" id="about">

        <div class="about-content">

            <div class="about-text">

                <h2>Tentang Jurusan PPLG</h2>

                <p>
                    PPLG pengembangan perangkat lunak dan Gim
                    merupakan jurusan yang mempelajari
                    pemrograman pembuatan aplikasi,
                    dan pengembangan gim.
                </p>

                <div class="visi-misi">

                    <div class="visi-card">

                        <h4>◉ Visi</h4>

                        <p>
                            Menjadi jurusan yang unggul
                            dalam teknologi.
                        </p>

                    </div>

                    <div class="visi-card">

                        <h4>◎ Misi</h4>

                        <p>
                            Mengembangkan keterampilan
                            teknologi dan kreativitas siswa.
                        </p>

                    </div>

                </div>

            </div>


            <!-- ILUSTRASI KOMPUTER -->
            <div class="computer">

                <svg viewBox="0 0 180 160">

                    <rect x="18" y="12" width="130"
                        height="90" rx="3"
                        fill="#aaa" stroke="#333" stroke-width="3"/>

                    <rect x="24" y="18" width="118"
                        height="77"
                        fill="#54b9dd" stroke="#333" stroke-width="2"/>

                    <path d="M75 102 V119 H94 V102"
                        fill="#888" stroke="#333" stroke-width="2"/>

                    <path d="M60 119 H108 L116 126 H52 Z"
                        fill="#999" stroke="#333" stroke-width="2"/>

                    <rect x="22" y="130" width="120"
                        height="13" rx="3"
                        fill="#bbb" stroke="#333" stroke-width="2"/>

                    <path d="M32 134 H132 M40 130 V137 M50 130 V137
                        M60 130 V137 M70 130 V137 M80 130 V137
                        M90 130 V137 M100 130 V137 M110 130 V137"
                        stroke="#555" stroke-width="1"/>

                </svg>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 Jurusan PPLG. All Rights Reserved.</p>
    </footer>

</body>
</html>
