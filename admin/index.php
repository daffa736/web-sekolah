<?php
session_start();
if(!isset($_SESSION['status_login'])){
    echo "<script>window.location='../login.php?msg=Harap Login Dulu'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../asset/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-...==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Document</title>
</head>

<body>

    <div class="navbar ">
        <div class="container ">
            <h2 class="nav-brand float-left "> Nama Sekolah</h2>



            <!-- navbar menu -->
            <ul class="nav-menu float-left">
                <li><a href="">Dashboard</a></li>

                <?php if($_SESSION['ulevel'] == 'Super Admin'){?>
                <li><a href="">Pengguna</a></li>
                <?php }elseif($_SESSION['ulevel'] == ' Admin'){ ?>

                <li><a href="">Jurusan</a></li>
                <li><a href="">Galeri</a></li>
                <li><a href="">Informasi</a></li>
                <li>

                    <a href="">Pengaturan <i class="fa fa-caret-down"></i></a>

                    <!-- submenu -->
                    <ul class="dropdown">
                        <li><a href="">Identitias Sekolah</a></li>
                        <li><a href="">Tentang Sekolah</a></li>
                        <li><a href="">Kepala Sekolah</a></li>
                    </ul>
                </li>
                <?php  } ?>
                <li>
                    <a href=""><?= $_SESSION['uname']?> (<?= $_SESSION['ulevel'] ?>)<i class="fa fa-caret-down"></i></a>

                    <!-- submenu -->
                    <ul class="dropdown">

                        <li><a href="">Ubah Password</a></li>
                        <li><a href="logout.php">Keluar</a></li>
                    </ul>
                </li>
            </ul>
            <div class="clearfix"></div>
        </div>
    </div>

    <!-- content -->
     <div class="content">
        <div class="container">
            <div class="box">
                <div class="box-header">
                    Dashboard
                </div>

                <div class="box-body">
                    Selamat datang <?= $_SESSION['uname'] ?>
                </div>
            </div>
        </div>
     </div>
     <div class="footer">
        <div class="container text-center">
            Copyright &copy; 2026 -SMKN 1 Padaherang
        </div>
     </div>
</body>

</html>