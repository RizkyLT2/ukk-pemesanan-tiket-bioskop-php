<?php
    require __DIR__ . '/../../includes/config.php';

    if (isset($_GET['id_pemesanan'])) {
        $id_pemesanan = $_GET['id_pemesanan'];

        $query = "DELETE FROM pemesanan WHERE id_pemesanan = :id_pemesanan";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':id_pemesanan', $id_pemesanan);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.replace('/pages/pemesanan/index.php');</script>";
        } else {
            echo "<script>alert('Data tidal berhasil dihapus!');</script>";
        }
    }
?>