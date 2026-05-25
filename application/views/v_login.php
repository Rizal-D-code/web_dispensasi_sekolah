<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>
    <link href="<?php echo base_url(); ?>assets/tp_loginregist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/tp_loginregist/font-awesome/css/font-awesome.css" rel="stylesheet">

    <link href="<?php echo base_url(); ?>assets/tp_loginregist/css/animate.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/tp_loginregist/css/style.css" rel="stylesheet">
</head>

<style>
    body {
        background-image: url(assets/tp_admin/assets/images/bg_surat.jpg);
        background-size: cover;

    }
</style>

<body class="dark-bg">
    <?php echo $this->session->flashdata('alert'); ?>
    <div class="loginColumns animated fadeInDown">
        <div class="row text-orange">
            <div class="col-md-6">
                <h2 class="font-bold ">Website Surat izin</h2>
                <p>
                    <b>Silahkan login terlebih dahulu</b>
                </p>
                
            </div>

            <div class="col-md-6">
                <div class="ibox-content">
                    <form class="m-t" role="form" method="POST" action="<?php echo base_url(); ?>auth/login">
                        <div class="form-group">
                            <input type="text" class="form-control" name="username" id="username" placeholder="Username" required="">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="password" id="password" placeholder="Password" required="">
                        </div>
                        <button type="submit" class="btn btn-primary block full-width m-b">Login</button>

                       

                        <p class="text-muted text-center">
                            <small>Do not have an account?</small>
                        </p>
                        <a class="btn btn-sm btn-white btn-block" href="<?php echo base_url(); ?>auth/register">Buat Akun</a>
                    </form>
                   
                </div>
            </div>
        </div>
        <hr />
        <div class="row text-dark">
            <div class="col-md-6">
                <b>Login Page</b>
            </div>
            <div class="col-md-6 text-right text-dark">
                <small>© 2023 JJJ</small>
            </div>
        </div>
    </div>

</body>

</html>