<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'"));
?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Edit Data Anggota</h2>

    <form action="edit_proses.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $data['id_anggota'] ?>">

        Nama:
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required>

        Alamat:
        <input type="text" name="alamat" value="<?= $data['alamat'] ?>" required>

        Email:
        <input type="email" name="email" value="<?= $data['email'] ?>" required>

        Status Keanggotaan:
        <select name="status">
            <option <?= ($data['status_keanggotaan']=="Aktif"?"selected":"") ?>>Aktif</option>
            <option <?= ($data['status_keanggotaan']=="Tidak Aktif"?"selected":"") ?>>Tidak Aktif</option>
        </select>

        Foto Profil:
        <img src="upload/<?= $data['profil'] ?>" width="70"><br>
        <input type="file" name="profil">

        <input type="submit" value="Update">
    </form>
</div>