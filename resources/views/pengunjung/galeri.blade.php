<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Pengerjaan | Bengkel Las Dhea</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #fff;
            color: #151515;
        }

        .galeri-page {
            padding: 70px 6%;
        }

        .galeri-page-container {
            max-width: 1500px;
            margin: 0 auto;
        }

        .galeri-page-header {
            margin-bottom: 55px;
        }

        .galeri-page-header a {
            display: inline-block;
            margin-bottom: 30px;
            color: #ff6900;
            text-decoration: none;
            font-weight: 700;
        }

        .galeri-page-header h1 {
            font-size: clamp(30px, 4vw, 46px);
            font-weight: 800;
            margin-bottom: 15px;
        }

        .galeri-page-header p {
            color: #606060;
            font-size: 18px;
            line-height: 1.7;
        }

        .galeri-page-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
        }

        .galeri-page-card {
            overflow: hidden;
            border-radius: 15px;
            background: #f1f1f1;
        }

        .galeri-page-card img {
            display: block;
            width: 100%;
            height: 340px;
            object-fit: cover;
            transition: transform 0.35s;
        }

        .galeri-page-card:hover img {
            transform: scale(1.04);
        }

        .galeri-page-card h3 {
            padding: 17px 20px;
            font-size: 17px;
        }

        .galeri-page-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 0;
            color: #666;
        }

        @media (max-width: 900px) {
            .galeri-page-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .galeri-page {
                padding: 45px 5%;
            }

            .galeri-page-grid {
                grid-template-columns: 1fr;
            }

            .galeri-page-card img {
                height: 300px;
            }
        }
    </style>
</head>

<body>

    <main class="galeri-page">

        <div class="galeri-page-container">

            <header class="galeri-page-header">

                <a href="{{ url('/') }}#galeri">
                    ← Kembali ke Beranda
                </a>

                <h1>SELURUH HASIL PENGERJAAN</h1>

                <p>
                    Dokumentasi berbagai proyek yang telah dikerjakan
                    oleh Bengkel Las Dhea.
                </p>

            </header>

            <div class="galeri-page-grid">

                @forelse ($galeri as $item)

                    <article class="galeri-page-card">

                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            alt="{{ $item->nama_galeri }}"
                            loading="lazy"
                        >

                        <h3>{{ $item->nama_galeri }}</h3>

                    </article>

                @empty

                    <p class="galeri-page-empty">
                        Belum ada dokumentasi pekerjaan.
                    </p>

                @endforelse

            </div>

        </div>

    </main>

</body>

</html>