<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$email = $_POST['email'];
$status = $_POST['status'];

if ($_FILES['profil']['name'] != "") {
    $foto = $_FILES['profil']['name'];
    $tmp = $_FILES['profil']['tmp_name'];
    move_uploaded_file($tmp, "upload/" . $foto);

    mysqli_query($koneksi, "UPDATE anggota SET 
        nama='$nama',
        alamat='$alamat',
        email='$email',
        profil='$foto',
        status_keanggotaan='$status'
    WHERE id_anggota='$id'");

} else {
    mysqli_query($koneksi, "UPDATE anggota SET 
        nama='$nama',
        alamat='$alamat',
        email='$email',
        status_keanggotaan='$status'
    WHERE id_anggota='$id'");
}

header("location:index.php");
?>