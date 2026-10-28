<?php
$host = "localhost";
$user = "root"; 
$pass = "";     
$db   = "db_kampus_102022500149";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email   = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);

    $query = "INSERT INTO profil_user (nama, email, telepon) VALUES ('$nama', '$email', '$telepon')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data profil berhasil disimpan!');
                window.location='form_profil.php';
              </script>";
    } else {
        echo "Error saat menyimpan: " . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>