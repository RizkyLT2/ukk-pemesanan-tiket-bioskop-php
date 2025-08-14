<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <?php
        
        if (isset($_GET['id_film'])) {
            $id_film = $_GET['id_film'];
            $query = "SELECT * FROM film where id_film = " . $id_film . " limit 1";
            $stmt = $pdo->query($query);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            
        } 
    ?>

    <div class="card border-radius p-4">
        <!-- baris judul halaman dan tombol tambah -->
        <div class="row align-items-center">
            <div class="col">
                <h1>Edit Data Siswa</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/film/" class="btn btn-sm btn-outline-secondary"> 
                    Kembali
                </a>
            </div>
        </div>
        <!-- baris untuk tabel -->
        <div class="row mt-4">
            <div class="col">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Nama Film</label>
                        <input type="text" name="judul" value="<?= $data['judul'] ?>" class="form-control" id="inputName" placeholder="Masukkan judul film" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" value="<?= $data['deskripsi'] ?>" class="form-control" id="deskripsi" placeholder="Masukkan Kelas Siswa" required>
                    </div>
                    <div class="mb-3">
                        <label for="durasi" class="form-label">Durasi</label>
                        <input type="text" name="durasi" value="<?= $data['durasi'] ?>" class="form-control" id="durasi" placeholder="Masukkan Kelas Siswa" required>
                    </div>
                    <div class="mb-3">
                        <label for="ratting" class="form-label">Ratting</label>
                        <input type="text" name="ratting" value="<?= $data['ratting'] ?>" class="form-control" id="ratting" placeholder="Masukkan Kelas Siswa" required>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                    </div>
                </form>

                <?php 
                    
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $judul = $_POST['judul'];
                        $deskripsi = $_POST['deskripsi'];
                        $durasi = $_POST['durasi'];                        
                        $ratting = $_POST['ratting'];                        

                        $query = "UPDATE film SET judul = :judul, deskripsi = :deskripsi, durasi = :durasi, ratting = :ratting";

                        $query .= " WHERE id_film = :id_film";
                        
                        $stmt = $pdo->prepare($query);
                        
                        $stmt->bindParam(':id_film', $id_film);
                        $stmt->bindParam(':judul', $judul);
                        $stmt->bindParam(':deskripsi', $deskripsi);
                        $stmt->bindParam(':durasi', $durasi);
                        $stmt->bindParam(':ratting', $ratting);
                        
                        if ($stmt->execute()) {
                            echo "<script>alert('Data berhasil diubah!'); window.location.replace('/pages/film/index.php');</script>";
                        } else {
                            echo "<script>alert('Data tidal berhasil ditambah!');</script>";
                        }
                    }
                
                ?>

            </div>
        </div>
    </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>