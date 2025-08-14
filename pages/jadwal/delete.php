<?php
    require __DIR__ . '/../../includes/config.php';

    if (isset($_GET['id_jadwal'])) {
        $id_jadwal = $_GET['id_jadwal'];

        $query = "DELETE FROM jadwal WHERE id_jadwal = :id_jadwal";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':id_jadwal', $id_jadwal);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.replace('/pages/jadwal/index.php');</script>";
        } else {
            echo "<script>alert('Data tidal berhasil dihapus!');</script>";
        }
    }
?>