        <?php
        session_start();
        include "koneksi.php";

        ?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
            <link rel="stylesheet" href="asset/style.css">
        </head>

        <body>
            <div class="page-login">

                <div class="box box-login">

                    <div class="box-header text-center">
                        Halaman Login
                    </div>

                    <div class="box-body">
                        <form action="" method="post" class="">
                            <div class="form-group">
                                <label for="form-label" class="ml-3">Username:</label>
                                <input type="text" name="user" class="input-control" placeholder="Masukan username.."><br><br>

                                <label for="" class="">Password:</label>
                                <input type="text" name="pass" class="input-control" placeholder="Masukan password..."><br><br>
                            </div>

                            <button type="submit" name="submit" class="btn">login</button>

                        </form>
                    </div>
                    <div class="box-footer text-center">
                        <a href="" style="text-decoration: none; color:rgb(72,75,75); border-bottom:2px solid; padding:1px;">Halaman Utama</a>
                    </div>
                </div>
            </div>
            <?php

            if (isset($_POST['submit'])) {

                $user = $_POST['user'];
                $password = $_POST['pass'];

                $cek = mysqli_query($coon, "SELECT * FROM pengguna WHERE username ='$user'");
                if (mysqli_num_rows($cek) > 0) {
                    $d = mysqli_fetch_object($cek);
                    if ($password == $d->password) {
                        $_SESSION['status_login'] = true;
                        $_SESSION['id']           = $d->id;
                        $_SESSION['unama']        = $d->nama;
                        $_SESSION['ulevel']       = $d->level;
                        echo "<script>alert('berhasil masuk')</script>";
                    } else {
                        echo "<script>alert(' password salah')</script>";
                    }
                } else {
                    echo "<script>alert('username salah')</script>";
                }
            }

            ?>
        </body>

        </html>