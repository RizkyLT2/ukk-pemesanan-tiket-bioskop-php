<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2>Tambah Data Film</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="/pages/film/" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Film</label>
                        <input type="text" name="judul" class="form-control" id="id_film" placeholder="Masukkan Judul Film">
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" id="deskripsi" placeholder="Masukkan kelas siswa">
                    </div>
                    <div class="mb-3">
                        <label for="durasi" class="form-label">Durasi</label>
                        <input type="int" name="durasi" class="form-control" id="durasi">
                    </div>
                    </div>
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <input type="int" name="rating" class="form-control" id="rating">
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            date_default_timezone_set('Asia/Jakarta');

            $judul = $_POST['judul'];
            $deskripsi = $_POST['deskripsi'];
            $durasi = $_POST['durasi'];
            $rating = $_POST['rating'];

            $sql = "INSERT INTO film (judul, deskripsi, durasi, rating) VALUES (:judul, :deskripsi, :durasi, :rating)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':judul', $judul);
            $stmt->bindParam(':deskripsi', $deskripsi);
            $stmt->bindParam(':durasi', $durasi);
            $stmt->bindParam(':rating', $rating);
            
            if ($stmt->execute()) {
                echo "<script>alert('Data berhasil ditambah!'); window.location.replace('/pages/film/index.php');</script>";
            } else {
                echo "Failed to create user.";
            }
        }
    ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>