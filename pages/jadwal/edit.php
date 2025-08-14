<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <?php
        
        if (isset($_GET['id_jadwal'])) {
            $id_jadwal = $_GET['id_jadwal'];
            $query = "SELECT * FROM jadwal where id_jadwal = " . $id_jadwal . " limit 1";
            $stmt = $pdo->query($query);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            $query = "SELECT * FROM film";
            $stmt = $pdo->query($query);
            $dataFilm = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } 
    ?>

    <div class="card border-radius p-4">
        <!-- baris judul halaman dan tombol tambah -->
        <div class="row align-items-center">
            <div class="col">
                <h1>Edit Data Jadwal</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/jadwal/" class="btn btn-sm btn-outline-secondary"> 
                    Kembali
                </a>
            </div>
        </div>
        <!-- baris untuk tabel -->
        <div class="row mt-4">
            <div class="col">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Film</label>
                        <select name="judul" id="judul" class="form-control">
                            <?php foreach ($dataFilm as $key => $film) : ?>
                                <option value="<?= $film['id_film'] ?>" <?= ($film['id_film'] == $data['id_film']) ? 'selected' : '' ?>>
                                    <?= $film['judul'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" class="form-control" id="tanggal">
                    </div>
                    <div class="mb-3">
                        <label for="jam" class="form-label">Jam</label>
                        <input type="number" name="jam" value="<?= $data['jam'] ?>" class="form-control" id="jam" placeholder="Masukkan jam" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga_tiket" class="form-label">Harga Tiket</label>
                        <input type="number" name="harga_tiket" value="<?= $data['harga_tiket'] ?>" class="form-control" id="harga_tiket" placeholder="Masukkan Harga Tiket" required>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                    </div>
                </form>

                <?php 
                    
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $id_film = $_POST["judul"];
                        $tanggal = $_POST['tanggal'];
                        $jam = $_POST['jam'];
                        $harga_tiket = $_POST['harga_tiket'];                        

                        $query = "UPDATE jadwal SET id_film = :id_film, tanggal = :tanggal, jam = :jam, harga_tiket = :harga_tiket";

                        $query .= " WHERE id_jadwal = :id_jadwal";
                        
                        $stmt = $pdo->prepare($query);
                        
                        $stmt->bindParam(':id_jadwal', $id_jadwal);
                        $stmt->bindParam(':id_film', $id_film);
                        $stmt->bindParam(':tanggal', $tanggal);
                        $stmt->bindParam(':jam', $jam);
                        $stmt->bindParam(':harga_tiket', $harga_tiket);
                        
                        if ($stmt->execute()) {
                            echo "<script>alert('Data berhasil diubah!'); window.location.replace('/pages/jadwal/index.php');</script>";
                        } else {
                            echo "<script>alert('Data tidal berhasil ditambah!');</script>";
                        }
                    }
                
                ?>

            </div>
        </div>
    </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>