<?php
    require __DIR__ . '/../../includes/config.php';

    if (isset($_GET['id_film'])) {
        $id_film = $_GET['id_film'];

        $query = "DELETE FROM film WHERE id_film = :id_film";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':id_film', $id_film);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.replace('/pages/film/index.php');</script>";
        } else {
            echo "<script>alert('Data tidal berhasil dihapus!');</script>";
        }
    }
?>