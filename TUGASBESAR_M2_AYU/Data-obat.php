<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Obat - Katalog Farmasi</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Katalog Farmasi Klinik</h1>
        <p>Informasi data obat yang tersedia di klinik</p>
    </header>

    <nav>
        <a href="Data-obat.php">Data Obat</a>
        <a href="kategori-obat.php">Kategori Obat</a>
    </nav>

    <main>

        <h2 class="judul-tengah">Data Obat</h2>

        <p class="keterangan">
            Berikut merupakan data obat yang tersedia pada katalog farmasi.
        </p>

        <div class="daftar-obat">

            <?php
            $obat = [
                [
                    "kode" => "OB001",
                    "nama" => "Paracetamol",
                    "kategori" => "Analgesik",
                    "sediaan" => "Tablet",
                    "pabrikan" => "Kimia Farma"
                ],
                [
                    "kode" => "OB002",
                    "nama" => "Amoxicillin",
                    "kategori" => "Antibiotik",
                    "sediaan" => "Sirup",
                    "pabrikan" => "Sanbe"
                ],
                [
                    "kode" => "OB003",
                    "nama" => "Ibuprofen",
                    "kategori" => "Analgesik",
                    "sediaan" => "Tablet",
                    "pabrikan" => "Novapharin"
                ],
                [
                    "kode" => "OB004",
                    "nama" => "Antasida",
                    "kategori" => "Antasida",
                    "sediaan" => "Sirup",
                    "pabrikan" => "Phapros"
                ]
            ];

            foreach ($obat as $data) {
            ?>

                <div class="card-obat">

                    <h3>
                        <?php echo $data["nama"]; ?>
                    </h3>

                    <p>
                        <b>Kode:</b>
                        <?php echo $data["kode"]; ?>
                    </p>

                    <p>
                        <b>Kategori:</b>
                        <?php echo $data["kategori"]; ?>
                    </p>

                    <p>
                        <b>Sediaan:</b>
                        <?php echo $data["sediaan"]; ?>
                    </p>

                    <p>
                        <b>Pabrikan:</b>
                        <?php echo $data["pabrikan"]; ?>
                    </p>

                    <button>Edit</button>
                    <button>Hapus</button>

                </div>

            <?php
            }
            ?>

        </div>

        <section>

            <h2>Tambah Data Obat</h2>

            <label>Kode Obat</label>
            <input type="text" placeholder="Contoh: OB005">

            <label>Nama Obat</label>
            <input type="text" placeholder="Masukkan nama obat">

            <label>Kategori Obat</label>
            <input type="text" placeholder="Masukkan kategori obat">

            <label>Sediaan</label>

            <select>
                <option>Tablet</option>
                <option>Sirup</option>
            </select>

            <label>Pabrikan</label>
            <input type="text" placeholder="Masukkan nama pabrikan">

            <br>
            <br>

            <button>Simpan Data</button>

        </section>

    </main>

</body>

</html>