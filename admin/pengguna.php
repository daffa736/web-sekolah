<?php
include 'header.php';
// include '../koneksi.php';
include __DIR__ . '/../koneksi.php';
?>

<!-- content -->
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                Pengguna
            </div>

            <div class="box-body">
                <a href="tambah.php" class="text-green"><i class="fa fa-plus"></i>Tambah</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $pengguna = mysqli_query($conn, "SELECT * FROM pengguna ORDER BY id DESC ");
                        if(mysqli_num_rows($pengguna) > 0){
                            while($p =  mysqli_fetch_array($pengguna)){
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?=  $p['nama'] ?></td>
                            <td><?=  $p['username'] ?></td>
                            <td><?=  $p['level'] ?></td>
                            <td>
                                <a href="" title="Edit Data"><i class="fa fa-edit"></i></a>|
                                <a href="" title="Hapus Data" class="text-red"><i class="fa-solid fa-trash"></i></a>
                            </td>
                           
                        </tr>
                        <?php }}else{  ?>
                        <tr>
                            <td colspan="5">Data Kosong</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php' ?>
</body>

</html>