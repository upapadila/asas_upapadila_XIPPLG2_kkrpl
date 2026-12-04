<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Website PPLG</title>

    <style>
      * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: Arial, sans-serif;
      }

      body {
          background: white;
          color: #111;
      }

      /* NAVBAR */
      header {
          height: 75px;
          background: #07547d;
          display: flex;
          align-items: center;
          justify-content: space-between;
          padding: 0 18px;
      }

      .logo {
          display: flex;
          align-items: center;
          gap: 13px;
          color: white;
          font-size: 19px;
          font-weight: bold;
      }

      .logo svg {
          width: 38px;
          height: 38px;
      }

      nav {
          display: flex;
          align-items: center;
          gap: 9px;
      }

      nav a {
          color: white;
          text-decoration: none;
          font-size: 14px;
          font-weight: bold;
          padding: 8px 17px;
          border-radius: 25px;
      }

      nav a:hover {
          background: #3999ca;
      }

      /* HALAMAN */
      .page {
          display: none;
          width: 564px;
          min-height: 372px;
          margin: auto;
          background: white;
      }

      #dashboard {
          display: block;
      }

      .page:target {
          display: block;
      }

      /* DASHBOARD */
      .dashboard-content {
          padding: 19px 21px;
      }

      .dashboard-top {
          display: flex;
          justify-content: space-between;
          align-items: center;
          min-height: 155px;
      }

      .dashboard-text {
          width: 330px;
      }

      .dashboard-text h2 {
          font-size: 16px;
          margin-bottom: 19px;
      }

      .dashboard-text p {
          font-size: 14px;
          line-height: 18px;
          margin-bottom: 22px;
      }

      .btn {
          display: inline-block;
          background: #07547d;
          color: white;
          text-decoration: none;
          border-radius: 22px;
          padding: 9px 12px;
          font-size: 13px;
          font-weight: bold;
      }

      .laptop {
          width: 170px;
          margin-right: 8px;
      }

      .laptop svg {
          width: 165px;
          height: 125px;
      }

      /* KARTU DASHBOARD */
      .features {
          display: grid;
          grid-template-columns: 1fr 1fr 1fr;
          gap: 27px;
          margin-top: 14px;
      }

      .feature {
          height: 68px;
          background: #80c4e5;
          border-radius: 11px;
          display: flex;
          align-items: center;
          padding: 9px;
          gap: 7px;
      }

      .feature-icon {
          font-size: 29px;
          color: #07547d;
      }

      .feature h3 {
          font-size: 13px;
          margin-bottom: 7px;
      }

      .feature p {
          font-size: 10px;
          line-height: 12px;
      }

      /* DATA GURU */
      #guru {
          padding: 24px 26px;
      }

      #guru h2 {
          text-align: center;
          font-size: 21px;
          margin-bottom: 8px;
      }

      .subjudul {
          text-align: center;
          font-size: 12px;
          margin-bottom: 10px;
      }

      .guru-container {
          display: grid;
          grid-template-columns: 1fr 1fr 1fr;
          grid-template-rows: 105px 105px;
          gap: 9px 12px;
          align-items: center;
      }

      .guru-card {
          min-height: 85px;
          background: #80c4e5;
          border-radius: 22px;
          padding: 10px;
          display: flex;
          align-items: center;
          gap: 10px;
      }

      .guru-card:nth-child(1) {
          grid-column: 1;
          grid-row: 1;
      }

      .guru-card:nth-child(2) {
          grid-column: 1;
          grid-row: 2;
      }

      .guru-card:nth-child(3) {
          grid-column: 2;
          grid-row: 1;
      }

      .guru-card:nth-child(4) {
          grid-column: 2;
          grid-row: 2;
      }

      .guru-card:nth-child(5) {
          grid-column: 3;
          grid-row: 1 / 3;
      }

      .profil {
          width: 39px;
          height: 39px;
          min-width: 39px;
          background: #b4d8e9;
          border-radius: 50%;
          display: flex;
          justify-content: center;
          align-items: center;
      }

      .profil svg {
          width: 27px;
          height: 27px;
      }

      .guru-card p {
          font-size: 11px;
          line-height: 14px;
      }

      /* ABOUT */
      #about {
          width: 612px;
          min-height: 327px;
          padding: 20px 28px;
      }

      .about-content {
          display: flex;
          justify-content: space-between;
          align-items: center;
          gap: 20px;
      }

      .about-text {
          width: 365px;
      }

      .about-text h2 {
          font-size: 21px;
          margin-bottom: 7px;
      }

      .about-text > p {
          font-size: 12px;
          line-height: 16px;
          margin: 0 8px 27px;
      }

      .visi-misi {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 15px;
          margin-left: 8px;
      }

      .visi {
          background: #80c4e5;
          height: 75px;
          border-radius: 11px;
          padding: 9px;
      }

      .visi h3 {
          font-size: 14px;
          font-weight: normal;
          margin-bottom: 5px;
      }

      .visi p {
          font-size: 11px;
          line-height: 14px;
      }

      .monitor {
          width: 145px;
          margin-right: 5px;
      }

      .monitor svg {
          width: 145px;
          height: 145px;
      }

      /* RESPONSIVE */
      @media (max-width: 620px) {
          header {
              height: auto;
              padding: 12px;
              flex-direction: column;
              gap: 10px;
          }

          nav {
              gap: 2px;
          }

          nav a {
              padding: 8px 10px;
              font-size: 12px;
          }

          .page,
          #about {
              width: 100%;
              min-height: 372px;
          }

          .dashboard-content {
              padding: 18px 14px;
          }

          .dashboard-top {
              gap: 5px;
          }

          .dashboard-text {
              width: 65%;
          }

          .laptop {
              width: 35%;
              margin: 0;
          }

          .laptop svg {
              width: 100%;
          }

          .features {
              gap: 7px;
          }

          .feature {
              padding: 5px;
              gap: 3px;
          }

          .feature-icon {
              font-size: 19px;
          }

          .feature h3 {
              font-size: 10px;
          }

          .feature p {
              font-size: 8px;
          }

          #guru {
              padding: 20px 12px;
          }

          .guru-container {
              grid-template-columns: 1fr 1fr;
              grid-template-rows: auto;
          }

          .guru-card:nth-child(n) {
              grid-column: auto;
              grid-row: auto;
          }

          .guru-card {
              padding: 8px;
          }

          .guru-card p {
              font-size: 10px;
          }

          #about {
              padding: 22px 14px;
          }

          .about-content {
              gap: 5px;
          }

          .about-text {
              width: 70%;
          }

          .visi-misi {
              gap: 7px;
          }

          .visi {
              height: auto;
              min-height: 75px;
          }

          .monitor {
              width: 28%;
              margin: 0;
          }

          .monitor svg {
              width: 100%;
          }
      }
    </style>
  </head>

  <body>
    <!-- NAVBAR -->
    <header>
      <div class="logo">
        <svg viewBox="0 0 40 40" fill="none">
          <rect
            x="4"
            y="4"
            width="32"
            height="23"
            stroke="#d5e7f0"
            stroke-width="3"
          />
          <path d="M20 27V33M13 35H27" stroke="#d5e7f0" stroke-width="3" />
          <circle cx="20" cy="30" r="1.5" fill="#d5e7f0" />
        </svg>
        PPLG
      </div>

      <nav>
        <a href="/">Dashboard</a>
        <a href="#guru">Data Guru</a>
        <a href="#about">About</a>
      </nav>
    </header>

    <!-- FRAME 1 DASHBOARD -->
    <section class="page" id="dashboard">
      <div class="dashboard-content">
        <div class="dashboard-top">
          <div class="dashboard-text">
            <h2>Dashboard PPLG</h2>

            <p>
              selamat datang di jurusan<br />
              pengembangan perangkat lunak dan gim!
            </p>

            <a href="#about" class="btn"> pelajari lebih lanjut → </a>
          </div>

          <!-- GAMBAR LAPTOP -->
          <div class="laptop">
            <svg viewBox="0 0 180 130">
              <defs>
                <linearGradient id="screen" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0" stop-color="#222" />
                  <stop offset="1" stop-color="#888" />
                </linearGradient>
              </defs>
              <path
                d="M73 14 L155 19 L139 91 L56 84 Z"
                fill="url(#screen)"
                stroke="#222"
                stroke-width="2"
              />
              <path d="M78 20 L149 24 L135 82 L63 77 Z" fill="#80c9dc" />
              <path
                d="M78 20 L149 24 L135 82 L63 77 Z"
                fill="#d4a16c"
                opacity=".4"
              />
              <path
                d="M56 84 L139 91 L164 105
                        Q166 108 159 109 L36 101
                        Q29 99 34 96 Z"
                fill="#c4cbd0"
                stroke="#555"
                stroke-width="1.5"
              />
              <path
                d="M64 86 L133 93 L148 101 L47 96 Z"
                fill="#888"
                stroke="#555"
              />
              <path d="M73 88 L127 94" stroke="#444" stroke-width="1" />
            </svg>
          </div>
        </div>

        <!-- KARTU FITUR -->
        <div class="features">
          <div class="feature">
            <div class="feature-icon">◉</div>
            <div>
              <h3>Profil Jurusan</h3>
              <p>PPLG adalah pemrograman dan teknologi</p>
            </div>
          </div>

          <div class="feature">
            <div class="feature-icon">▣</div>
            <div>
              <h3>Laboratorium</h3>
              <p>Lab komputer lengkap dan modern</p>
            </div>
          </div>

          <div class="feature">
            <div class="feature-icon">★</div>
            <div>
              <h3>Fasilitas</h3>
              <p>komputer,internet dan proyektor</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FRAME 2 DATA GURU -->
    <section class="page" id="guru">
      <h2>Data Guru PPLG</h2>
      <p class="subjudul">Daftar Guru Jurusan PPLG</p>

      <div class="guru-container">
        <div class="guru-card">
          <div class="profil">
            <svg viewBox="0 0 30 30" fill="none">
              <circle cx="15" cy="9" r="6" stroke="#80c4e5" stroke-width="3" />
              <path
                d="M3 27C3 17 27 17 27 27"
                stroke="#80c4e5"
                stroke-width="3"
              />
            </svg>
          </div>
          <p>
            GO01: Liayeu Diana inggria<br />
            Nip: 199088978865<br />
            Mapel: mata pelajaran pilihan
          </p>
        </div>

        <div class="guru-card">
          <div class="profil">
            <svg viewBox="0 0 30 30" fill="none">
              <circle cx="15" cy="9" r="6" stroke="#80c4e5" stroke-width="3" />
              <path
                d="M3 27C3 17 27 17 27 27"
                stroke="#80c4e5"
                stroke-width="3"
              />
            </svg>
          </div>
          <p>
            GO02: Andi muhammad P<br />
            Nip: 28793029837<br />
            Mapel:figma
          </p>
        </div>

        <div class="guru-card">
          <div class="profil">
            <svg viewBox="0 0 30 30" fill="none">
              <circle cx="15" cy="9" r="6" stroke="#80c4e5" stroke-width="3" />
              <path
                d="M3 27C3 17 27 17 27 27"
                stroke="#80c4e5"
                stroke-width="3"
              />
            </svg>
          </div>
          <p>
            GO03: Suminar<br />
            Nip:34567327899<br />
            Mapel:Laporan BRD
          </p>
        </div>

        <div class="guru-card">
          <div class="profil">
            <svg viewBox="0 0 30 30" fill="none">
              <circle cx="15" cy="9" r="6" stroke="#80c4e5" stroke-width="3" />
              <path
                d="M3 27C3 17 27 17 27 27"
                stroke="#80c4e5"
                stroke-width="3"
              />
            </svg>
          </div>
          <p>
            GO04: Bintang Anugrahing Widhi<br />
            Nip:4536789924<br />
            Mapel:Laravel
          </p>
        </div>

        <div class="guru-card">
          <div class="profil">
            <svg viewBox="0 0 30 30" fill="none">
              <circle cx="15" cy="9" r="6" stroke="#80c4e5" stroke-width="3" />
              <path
                d="M3 27C3 17 27 17 27 27"
                stroke="#80c4e5"
                stroke-width="3"
              />
            </svg>
          </div>
          <p>
            GO05: Deni Nurul<br />
            Nip:657789997653<br />
            Mapel: Data Base
          </p>
        </div>
      </div>
    </section>

    <!-- FRAME 3 ABOUT -->
    <section class="page" id="about">
      <div class="about-content">
        <div class="about-text">
          <h2>Tentang Jurusan PPLG</h2>

          <p>
            PPLG pengembangan perangkat lunak dan Gim merupakan jurusan yang
            mempelajari pemrograman pembuatan aplikasi,dan pengembangan gim.
          </p>

          <div class="visi-misi">
            <div class="visi">
              <h3>◉ Visi</h3>
              <p>Menjadi jurusan yang unggul dalam teknologi.</p>
            </div>

            <div class="visi">
              <h3>◎ Misi</h3>
              <p>Mengembangkan keterampilan teknologi dan kreativitas siswa.</p>
            </div>
          </div>
        </div>

        <!-- GAMBAR KOMPUTER -->
        <div class="monitor">
          <svg viewBox="0 0 160 150">
            <rect
              x="9"
              y="7"
              width="142"
              height="94"
              rx="3"
              fill="#c5c5c5"
              stroke="#333"
              stroke-width="2"
            />
            <rect
              x="15"
              y="13"
              width="130"
              height="81"
              fill="#55bce5"
              stroke="#333"
              stroke-width="1.5"
            />
            <circle cx="139" cy="98" r="2" fill="#333" />
            <rect
              x="68"
              y="101"
              width="25"
              height="13"
              fill="#aaa"
              stroke="#333"
            />
            <path
              d="M59 115 H102 L111 123 H50 Z"
              fill="#aaa"
              stroke="#333"
              stroke-width="2"
            />
            <rect
              x="13"
              y="124"
              width="134"
              height="15"
              rx="3"
              fill="#999"
              stroke="#222"
              stroke-width="2"
            />
            <path
              d="M22 128 H138 M22 133 H138"
              stroke="#333"
              stroke-width="1"
            />
            <path
              d="M30 127 V136 M42 127 V136 M54 127 V136
                    M66 127 V136 M78 127 V136 M90 127 V136
                    M102 127 V136 M114 127 V136 M126 127 V136"
              stroke="#333"
              stroke-width="1"
            />
          </svg>
        </div>
      </div>
    </section>
  </body>
</html>
<?php /**PATH C:\laragon\www\laravel-upa\resources\views/Dashboard.blade.php ENDPATH**/ ?>