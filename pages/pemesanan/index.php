<?php include __DIR__ . '../../../includes/config.php'; ?>
<?php include __DIR__ . '../../../includes/header.php'; ?>

    <?php

    

        $query = "
            SELECT * FROM pemesanan 
            JOIN jadwal on jadwal.id_jadwal = pemesanan.id_jadwal
        ";
        $stmt = $pdo->query($query);
        $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <div class="card border-radius p-4">
        <!-- baris judul halaman dan tombol tambah -->
        <div class="row align-items-center">
            <div class="col">
                <h1>List Data</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/pemesanan/create.php" class="btn btn-outline-primary"> 
                    Tambah Data
                </a>
            </div>
        </div>
        <!-- baris untuk tabel -->
        <div class="row mt-4">
            <div class="col">
                <table class="table table-border table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Jadwal</th>
                            <th>Nama pemesan</th>
                            <th>Kursi</th>
                            <th>Total Harga</th>
                            <th>Tanggal Pesan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Start Looping Foreach -->
                        <?php foreach ($datas as $key => $data) : ?>
                        <tr>
                            <td>
                                <?= $key + 1 ?>
                            </td>
                            <td>
                                <?= $data['tanggal'] ?>
                            </td>
                            <td>
                                <?= $data['nama_pemesan'] ?>
                            </td>
                            <td>
                                <?= $data['kursi'] ?>
                            </td>
                            <td>
                                <?= $data['total_harga'] ?>
                            </td>
                            <td>
                                <?= $data['tanggal_pesan'] ?>
                            </td>
                            <td class="text-center">
                                <a href="/pages/pemesanan/edit.php?id_pemesanan=<?= $data['id_pemesanan'] ?>" class="btn btn-sm btn-outline-warning">Ubah</a>
                                <a href="/pages/pemesanan/delete.php?id_pemesanan=<?= $data['id_pemesanan'] ?>" class="btn btn-sm btn-outline-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <!-- End Looping Foreach -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php include __DIR__ . '../../../includes/footer.php'; ?>