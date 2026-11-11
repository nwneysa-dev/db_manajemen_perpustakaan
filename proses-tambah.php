<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    
    $nomor_kartu  = trim($_POST['nomor_kartu']);
    $nama         = trim($_POST['nama']);
    $tipe         = trim($_POST['tipe']);
    $status_kartu = trim($_POST['status_kartu']);

    // Menggunakan Prepared Statement untuk keamanan optimal dari SQL Injection
    $sql = "INSERT INTO anggota (nomor_kartu, nama, tipe, status_kartu) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $nomor_kartu, $nama, $tipe, $status_kartu);
        $execute = mysqli_stmt_execute($stmt);

        if ($execute) {
            echo "<script>
                    alert('Data anggota berhasil disimpan!');
                    window.location='index.php';
                  </script>";
            exit();
        } else {
            echo "Gagal menyimpan data ke database: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Gagal menyiapkan statement database: " . mysqli_error($conn);
    }

} else {
    header('Location: index.php');
    exit();
}
?>