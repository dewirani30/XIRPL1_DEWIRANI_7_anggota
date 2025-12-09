<?php
include "koneksi.php";
?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Data Anggota</h2>

    <a href="tambah_anggota.php"><button>Tambah Anggota</button></a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>Profil</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $sql = mysqli_query($koneksi, "SELECT * FROM anggota");
        while ($row = mysqli_fetch_assoc($sql)) {
        ?>
        <tr>
            <td><?= $row['id_anggota'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['alamat'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <img src="upload/<?php echo $row['profil'] ?>" alt="Foto"  width="60" height="80" style="object-fit: cover;">
            </td>
            <td><?= $row['status_keanggotaan'] ?></td>
            <td>
                <a href="edit_anggota.php?id=<?= $row['id_anggota'] ?>" class="btn btn-primary btn-sm btn-sm-space btn-info">Edit</a> <br>
                <a href="hapus_anggota.php?id=<?= $row['id_anggota'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>