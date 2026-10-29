<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kategori Obat - Katalog Farmasi</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Katalog Farmasi Klinik</h1>
        <p>Informasi kategori obat yang digunakan di klinik</p>
    </header>

    <nav>
        <a href="Data-obat.php">Data Obat</a>
        <a href="kategori-obat.php">Kategori Obat</a>
    </nav>

    <main>

        <h2 class="judul-tengah">Kategori Obat</h2>

        <p class="keterangan">
            Berikut merupakan kategori obat yang tersedia pada katalog farmasi.
        </p>

        <div class="daftar-kategori">

            <?php
            $kategori = [
                [
                    "nama" => "Analgesik",
                    "keterangan" => "Obat yang digunakan untuk membantu meredakan nyeri."
                ],
                [
                    "nama" => "Antibiotik",
                    "keterangan" => "Obat yang digunakan untuk mengatasi infeksi bakteri."
                ],
                [
                    "nama" => "Antipiretik",
                    "keterangan" => "Obat yang digunakan untuk membantu menurunkan demam."
                ],
                [
                    "nama" => "Antasida",
                    "keterangan" => "Obat yang digunakan untuk membantu mengurangi kelebihan asam lambung."
                ]
            ];

            foreach ($kategori as $data) {
            ?>

                <div class="card-kategori">

                    <h3>
                        <?php echo $data["nama"]; ?>
                    </h3>

                    <p>
                        <?php echo $data["keterangan"]; ?>
                    </p>

                    <button>Edit</button>
                    <button>Hapus</button>

                </div>

            <?php
            }
            ?>

        </div>

        <section>

            <h2>Tambah Kategori</h2>

            <label>Nama Kategori</label>

            <input
                type="text"
                placeholder="Masukkan nama kategori"
            >

            <label>Keterangan</label>

            <input
                type="text"
                placeholder="Masukkan keterangan"
            >

            <br>
            <br>

            <button>Simpan Kategori</button>

        </section>

    </main>

</body>

</html>