<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    
    $nomor_kartu  = mysqli_real_escape_string($conn, $_POST['nomor_kartu']);
    $nama         = mysqli_real_escape_string($conn, $_POST['nama']);
    $tipe         = mysqli_real_escape_string($conn, $_POST['tipe']);
    $status_kartu = mysqli_real_escape_string($conn, $_POST['status_kartu']);

    $sql = "INSERT INTO anggota (nomor_kartu, nama, tipe, status_kartu) 
            VALUES ('$nomor_kartu', '$nama', '$tipe', '$status_kartu')";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>
                alert('Data anggota berhasil disimpan!');
                window.location='index.php';
              </script>";
        exit();
    } else {
        echo "Gagal menyimpan data ke database: " . mysqli_error($conn);
    }

} else {
    header('Location: index.php');
    exit();
}
?>