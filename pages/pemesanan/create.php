<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
    <?php
        $query = "SELECT * FROM jadwal";
        $stmt = $pdo->query($query);
        $dataJadwal = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2>Tambah Data Pemesanan</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="/pages/pemesanan/" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Film</label>
                        <select name="tanggal" id="tanggal" class="form-control">
                            <option selected disabled>-- pilih Tanggal Film --</option>
                            <?php foreach ($dataJadwal as $key => $data) : ?>
                                <option value="<?= $data['id_jadwal'] ?>"><?= $data['tanggal'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama_pemesan" class="form-label">Nama Pemesanan</label>
                        <input type="text" name="nama_pemesan" class="form-control" id="nama_pemesan">
                    </div>
                    <div class="mb-3">
                        <label for="kursi" class="form-label">Kursi</label>
                        <input type="text" name="kursi" class="form-control" id="kursi">
                    </div>
                    <div class="mb-3">
                        <label for="total_harga" class="form-label">Total Harga</label>
                        <input type="number" name="total_harga" class="form-control" id="total_harga">
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_pesan" class="form-label">Tanggal Pemesanan</label>
                        <input type="date" name="tanggal_pesan" class="form-control" id="tanggal_pesan">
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
            $id_jadwal = $_POST['tanggal'];
            $nama_pemesan = $_POST['nama_pemesan'];
            $kursi = $_POST['kursi'];
            $total_harga = $_POST['total_harga'];
            $tanggal_pesan = $_POST['tanggal_pesan'];

            $sql = "INSERT INTO pemesanan (id_jadwal, nama_pemesan, kursi, total_harga, tanggal_pesan) VALUES (:id_jadwal, :nama_pemesan, :kursi, :total_harga, :tanggal_pesan)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':id_jadwal', $id_jadwal);
            $stmt->bindParam(':nama_pemesan', $nama_pemesan);
            $stmt->bindParam(':kursi', $kursi);
            $stmt->bindParam(':total_harga', $total_harga);
            $stmt->bindParam(':tanggal_pesan', $tanggal_pesan);
            
            if ($stmt->execute()) {
                echo "<script>alert('Data berhasil ditambah!'); window.location.replace('/pages/pemesanan/index.php');</script>";
            } else {
                echo "Failed to create user.";
            }
        }
    ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>