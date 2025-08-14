<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <?php
        
        if (isset($_GET['id_pemesanan'])) {
            $id_pemesanan = $_GET['id_pemesanan'];
            $query = "SELECT * FROM pemesanan where id_pemesanan = " . $id_pemesanan . " limit 1";
            $stmt = $pdo->query($query);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            $query = "SELECT * FROM jadwal";
            $stmt = $pdo->query($query);
            $dataJadwal = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } 
    ?>

    <div class="card border-radius p-4">
        <!-- baris judul halaman dan tombol tambah -->
        <div class="row align-items-center">
            <div class="col">
                <h1>Edit Data</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/peminjam/" class="btn btn-sm btn-outline-secondary"> 
                    Kembali
                </a>
            </div>
        </div>
        <!-- baris untuk tabel -->
        <div class="row mt-4">
            <div class="col">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="jadwal" class="form-label">Jadwal Film</label>
                        <select name="jadwal" id="jadwal" class="form-control">
                            <?php foreach ($dataJadwal as $key => $row) : ?>
                                <option value="<?= $row['id_jadwal'] ?>"><?= $row['tanggal'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama_pemesan" class="form-label">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" value="<?= $data['nama_pemesan'] ?>" class="form-control" id="nama_pemesan">
                    </div>
                    </div>
                        <div class="mb-3">
                        <label for="kursi" class="form-label">Kursi</label>
                        <input type="text" name="kursi" value="<?= $data['kursi'] ?>" class="form-control" id="kursi">
                    </div>
                    <div class="mb-3">
                        <label for="total_harga" class="form-label">Total Harga </label>
                        <input type="number" name="total_harga" value="<?= $data['total_harga'] ?>" class="form-control" id="total_harga">
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_pesan" class="form-label">Tanggal Pesan</label>
                        <input type="date" name="tanggal_pesan" value="<?= $data['tanggal_pesan'] ?>" class="form-control" id="tanggal_pesan">
                    </div>   
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                    </div>
                </form>

                <?php 
                    
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $id_jadwal = $_POST['jadwal'];
                    $nama_pemesan = $_POST['nama_pemesan'];
                    $kursi = $_POST['kursi'];
                    $total_harga = $_POST['total_harga'];
                    $tanggal_pesan = $_POST['tanggal_pesan'];
                                    
                    $query = "UPDATE pemesanan 
                              SET id_jadwal = :id_jadwal, 
                                  nama_pemesan = :nama_pemesan, 
                                  kursi = :kursi, 
                                  total_harga = :total_harga, 
                                  tanggal_pesan = :tanggal_pesan
                              WHERE id_pemesanan = :id_pemesanan";
                
                    $stmt = $pdo->prepare($query);
                                    
                    $stmt->bindParam(':id_jadwal', $id_jadwal); 
                    $stmt->bindParam(':nama_pemesan', $nama_pemesan);
                    $stmt->bindParam(':kursi', $kursi);
                    $stmt->bindParam(':total_harga', $total_harga);
                    $stmt->bindParam(':tanggal_pesan', $tanggal_pesan);
                    $stmt->bindParam(':id_pemesanan', $id_pemesanan);
                    
                    if ($stmt->execute()) {
                        echo "<script>alert('Data berhasil ditambah!'); window.location.replace('/pages/pemesanan/index.php');</script>";
                    } else {
                        echo "Failed to create user.";
                        }
                    }
                
                ?>

            </div>
        </div>
    </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>