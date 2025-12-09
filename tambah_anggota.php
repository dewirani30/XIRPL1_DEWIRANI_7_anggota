<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Tambah Data Anggota</h2>

    <form action="tambah_proses.php" method="POST" enctype="multipart/form-data">

        Nama:
        <input type="text" name="nama" required>

        Alamat:
        <input type="text" name="alamat" required>

        Email:
        <input type="email" name="email" required>

        Status Keanggotaan:
        <select name="status">
            <option>Aktif</option>
            <option>Tidak Aktif</option>
        </select>

        Foto Profil:
        <input type="file" name="profil" required>

        <input type="submit" value="Simpan">

    </form>
</div>