<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
    <?php
        $query = "SELECT * FROM film";
        $stmt = $pdo->query($query);
        $dataFilm = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2>Tambah Data Buku</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="/pages/jadwal/" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="judul" class="form-label">judul Film</label>
                        <select name="judul" id="judul" class="form-control">
                            <option selected disabled>-- pilih nama film --</option>
                            <?php foreach ($dataFilm as $key => $data) : ?>
                                <option value="<?= $data['id_film'] ?>"><?= $data['judul'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" id="tanggal" placeholder="Masukkan tanggal">
                    </div>
                    <div class="mb-3">
                        <label for="jam" class="form-label">Jam</label>
                        <input type="number" name="jam" class="form-control" id="jam" placeholder="Masukkan jam ">
                    </div>
                    <div class="mb-3">
                        <label for="harga_tiket" class="form-label">Harga Tiket</label>
                        <input type="number" name="harga_tiket" class="form-control" id="harga_tiket">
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

            $id_film = $_POST['judul'];
            $tanggal = $_POST['tanggal'];
            $jam = $_POST['jam'];
            $harga_tiket = $_POST['harga_tiket'];

            $sql = "INSERT INTO jadwal (id_film, tanggal, jam, harga_tiket) VALUES (:id_film, :tanggal, :jam, :harga_tiket)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindparam(':id_film', $id_film);
            $stmt->bindParam(':tanggal', $tanggal);
            $stmt->bindParam(':jam', $jam);
            $stmt->bindParam(':harga_tiket', $harga_tiket);
            
            if ($stmt->execute()) {
                echo "<script>alert('Data berhasil ditambah!'); window.location.replace('/pages/jadwal/index.php');</script>";
            } else {
                echo "Failed to create user.";
            }
        }
    ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>