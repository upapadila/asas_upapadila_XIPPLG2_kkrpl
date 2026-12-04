
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 90%;
            max-width: 650px;
            text-align: center;
        }

        h2 {
            font-size: 22px;
            color: black;
            margin-bottom: 7px;
        }

        .subtitle {
            font-size: 13px;
            margin-bottom: 10px;
            color: #333;
        }

        .guru-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            align-items: center;
        }

        .guru-card {
            background-color: #80c5e3;
            border-radius: 22px;
            min-height: 85px;
            padding: 12px 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
        }

        .guru-card:nth-child(3) {
            grid-column: 3;
            grid-row: 1;
            transform: translateY(65px);
        }

        .guru-card:nth-child(4) {
            grid-column: 2;
            grid-row: 2;
        }

        .guru-card:nth-child(5) {
            grid-column: 3;
            grid-row: 2;
            visibility: hidden;
        }

        .guru-card:nth-child(2) {
            grid-column: 2;
            grid-row: 1;
        }

        .guru-card:nth-child(1) {
            grid-column: 1;
            grid-row: 1;
        }

        .guru-card:nth-child(4) {
            grid-column: 2;
            grid-row: 2;
        }

        .guru-card:nth-child(5) {
            grid-column: 1;
            grid-row: 2;
        }

        .guru-card:nth-child(3) {
            grid-column: 3;
            grid-row: 1 / span 2;
            transform: translateY(0);
        }

        .guru-card:nth-child(4) {
            grid-column: 2;
            grid-row: 2;
        }

        .guru-card:nth-child(5) {
            grid-column: 1;
            grid-row: 2;
        }

        .guru-card:nth-child(3) {
            grid-column: 3;
            grid-row: 1 / span 2;
        }

        .avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            background-color: #b6dff0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .avatar svg {
            width: 29px;
            height: 29px;
            stroke: #80c5e3;
            fill: none;
            stroke-width: 2.5;
        }

        .guru-info {
            font-size: 11px;
            color: black;
            line-height: 1.25;
        }

        .guru-info p {
            margin: 1px 0;
        }

        @media (max-width: 550px) {
            .guru-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .guru-card:nth-child(n) {
                grid-column: auto;
                grid-row: auto;
            }

            .guru-card {
                min-height: 95px;
            }
        }

        @media (max-width: 360px) {
            .guru-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Data Guru PPLG</h2>
        <p class="subtitle">Daftar Guru Jurusan PPLG</p>

        <div class="guru-container">

            <!-- Guru 1 -->
            <div class="guru-card">
                <div class="avatar">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-5 3-7 8-7s8 2 8 7"/>
                    </svg>
                </div>

                <div class="guru-info">
                    <p>G001: Layeu Diana inggria</p>
                    <p>Nip: 199088978865</p>
                    <p>Mapel: Mata Pelajaran Pilihan</p>
                </div>
            </div>

            <!-- Guru 2 -->
            <div class="guru-card">
                <div class="avatar">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-5 3-7 8-7s8 2 8 7"/>
                    </svg>
                </div>

                <div class="guru-info">
                    <p>G003: Suminar</p>
                    <p>Nip: 34567327899</p>
                    <p>Mapel: Laporan BRD</p>
                </div>
            </div>

            <!-- Guru 3 -->
            <div class="guru-card">
                <div class="avatar">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-5 3-7 8-7s8 2 8 7"/>
                    </svg>
                </div>

                <div class="guru-info">
                    <p>G005: Deni Nurul</p>
                    <p>Nip: 657789997653</p>
                    <p>Mapel: Data Base</p>
                </div>
            </div>

            <!-- Guru 4 -->
            <div class="guru-card">
                <div class="avatar">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-5 3-7 8-7s8 2 8 7"/>
                    </svg>
                </div>

                <div class="guru-info">
                    <p>G002: Andi Muhammad P</p>
                    <p>Nip: 28793029837</p>
                    <p>Mapel: Figma</p>
                </div>
            </div>

            <!-- Guru 5 -->
            <div class="guru-card">
                <div class="avatar">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-5 3-7 8-7s8 2 8 7"/>
                    </svg>
                </div>

                <div class="guru-info">
                    <p>G004: Bintang Anggrahing Widhi</p>
                    <p>Nip: 45367899294</p>
                    <p>Mapel: Laravel</p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
