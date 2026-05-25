<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    <link href="<?php echo base_url(); ?>assets/tp_loginregist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/tp_loginregist/css/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/tp_loginregist/css/plugins/iCheck/custom.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/tp_loginregist/css/animate.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/tp_loginregist/css/style.css" rel="stylesheet">

</head>

<body class="gray-bg">

    <div class="middle-box text-center loginscreen   animated fadeInDown">
        <div>
            <div>

                <h1 class="logo-name">JJJ</h1>

            </div><BR>
            <h3>Daftar Akun</h3>
            <p>Buat akun terlebih dahulu</p>
            <form class="m-t" role="form" method="post" action="<?php echo  base_url() . 'auth/register_proccess' ?>">


                <div class="form-group">
                    <input type="text" class="form-control" id="nisn" name="nisn" placeholder="Nisn" required="">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama" required="">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required="">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="No hp" required="">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" id="kelas" name="kelas" placeholder="Kelas" required="">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required="">
                </div>
                <button type="submit" class="btn btn-primary block full-width m-b">Register</button>

                <p class="text-muted text-center"><small>Sudah memiliki akun</small></p>
                <a class="btn btn-sm btn-white btn-block" href="<?php echo base_url(); ?>auth">Login</a>
            </form>
        </div>
    </div>

    <!-- Mainly scripts -->
    <script src="<?php echo base_url(); ?>assets/tp_loginregist/js/jquery-3.1.1.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/tp_loginregist/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/tp_loginregist/js/bootstrap.js"></script>
    <!-- iCheck -->
    <script src="<?php echo base_url(); ?>assets/tp_loginregist/js/plugins/iCheck/icheck.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.i-checks').iCheck({
                checkboxClass: 'icheckbox_square-green',
                radioClass: 'iradio_square-green',
            });
        });
    </script>
</body>

</html>