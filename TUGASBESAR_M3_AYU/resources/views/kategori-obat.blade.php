<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Obat - Katalog Farmasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <aside>
        <h2>Katalog Farmasi</h2>
        <a href="data-obat.blade.php">Data Obat</a> 
        <a href="kategori-obat.blade.php">Kategori Obat</a>
    </aside>

    <main>
        <h1>Kategori Obat</h1>
        <p>Data kategori obat pada katalog farmasi klinik</p>

        <section>
            <h2>Daftar Kategori Obat</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                   include 'C:/xampp/htdocs/farmasi/koneksi.php';
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM kategori");
                    while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($d['nama_kategori']); ?></td>
                        <td><?php echo htmlspecialchars($d['keterangan']); ?></td>
                        <td>
                            <button type="button">Edit</button>
                            <button type="button">Hapus</button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Tambah Kategori</h2>
            <form action="proses_tambah_kategori.php" method="POST">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" placeholder="Masukkan nama kategori" required>

                <label>Keterangan</label>
                <input type="text" name="keterangan" placeholder="Masukkan keterangan" required>

                <button type="submit">Simpan</button>
            </form>
        </section>
    </main>
</body>
</html>