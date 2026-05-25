<!DOCTYPE html>
<html>

<head>
    <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet" />
    <title>Document</title>
    <!-- <link href="<?php echo base_url(); ?>assets/tp_cetakpdf/css/main.css" rel="stylesheet"> -->

</head>

<body>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-size: 14px;

        }


        .v2_2 {
            width: 842px;
            height: 595px;
            background: rgba(255, 255, 255, 1);
            opacity: 1;
            position: relative;
            top: 40px;
            left: 10px;
            overflow: hidden;
        }

        .v2_29 {
            width: 154px;
            height: 39px;
            background: rgba(255, 255, 255, 1);
            margin: 5px;
            opacity: 1;
            position: absolute;
            top: 423px;
            left: 13px;
            overflow: hidden;
        }

        .v2_26 {
            width: 154px;
            color: purple;
            position: relative;
            top: 420px;
            left: 600px;
            font-family: Inter;
            font-weight: Regular;
            font-size: 14px;
            opacity: 1;
            text-align: left;
        }

        .v2_27 {
            width: 73px;
            color: purple;
            position: absolute;
            top: 445px;
            left: 640px;
            font-family: Inter;
            font-weight: Regular;
            font-size: 14px;
            opacity: 1;
            text-align: left;
        }

        .v1_4 {
            width: 782px;
            height: 532px;
            background: rgba(149, 66, 136, 0);
            opacity: 1;
            position: absolute;
            top: 31px;
            left: 30px;
            border: 3px solid rgba(149, 66, 136, 1);
            overflow: hidden;
        }

        .v1_5 {
            width: 136px;
            height: 131px;
            background: url("/assets/tp_cetakpdf/images/v1_5.png");
            background-repeat: no-repeat;
            background-position: center center;
            background-size: cover;
            opacity: 1;
            position: absolute;
            top: 58px;
            left: 60px;
            overflow: hidden;
        }

        .name {
            color: #fff;
        }

        .v2_6 {
            width: 5px;
            height: 131px;
            background: url("/assets/tp_cetakpdf/images/v2_6.png");
            background-repeat: no-repeat;
            background-position: center center;
            background-size: cover;
            opacity: 1;
            position: absolute;
            top: 57px;
            left: 214px;
            overflow: hidden;
        }

        .v2_13 {
            width: 624px;
            height: 120px;

            background-repeat: no-repeat;
            background-position: center center;
            background-size: cover;
            opacity: 1;
            position: absolute;
            top: 61px;
            left: 239px;
            overflow: hidden;
        }

        .v2_15 {
            width: 624px;
            height: 120px;

            background-repeat: no-repeat;
            background-position: center center;
            background-size: cover;
            opacity: 1;
            position: relative;
            top: 0px;
            left: 0px;
            overflow: hidden;
        }

        .v2_16 {
            width: 334px;
            color: purple;
            position: absolute;
            top: 221px;
            left: 254px;
            font-family: Inter;
            font-weight: Bold;
            font-size: 18px;
            opacity: 1;
            text-align: left;
        }

        .v2_18 {
            width: 124px;
            color: purple;
            position: absolute;
            top: 270px;
            left: 116px;
            font-family: Inter;
            font-weight: Regular;
            font-size: 14px;
            opacity: 1;
            text-align: left;
        }

        .v2_28 {
            width: 206px;
            color: purple;
            position: absolute;
            top: 298px;
            left: 138px;
            font-family: Inter;
            font-weight: Regular;
            font-size: 14px;
            opacity: 1;
            text-align: left;
        }

        .v2_21 {
            width: 206px;
            color: purple;
            position: absolute;
            top: 328px;
            left: 138px;
            font-family: Inter;
            font-weight: Regular;
            font-size: 14px;
            opacity: 1;
            text-align: left;
        }

        .v2_22 {
            width: 317px;
            color: purple;
            position: absolute;
            top: 358px;
            left: 138px;
            font-family: Inter;
            font-weight: Regular;
            font-size: 14px;
            opacity: 1;
            text-align: left;
        }

        .v2_25 {
            width: 462px;
            color: purple;
            position: absolute;
            top: 386px;
            left: 116px;
            font-family: Inter;
            font-weight: Regular;
            font-size: 14px;
            opacity: 1;
            text-align: left;
        }

        .v2_37 {
            width: 334px;
            height: 2px;
            background: url("/assets/tp_cetakpdf/images/v2_37.png");
            background-repeat: no-repeat;
            background-position: center center;
            background-size: cover;
            opacity: 1;
            position: absolute;
            top: 243px;
            left: 254px;
            overflow: hidden;
        }
    </style>

    <div class="v2_2">
        <?php
        foreach ($surat as $b) {
        ?>

            <div class="v1_4"></div>
            <div class="v1_5">
                <img style="width:120px;" src="<?php echo base_url(); ?>assets/tp_cetakpdf/images/v1_5.png">
            </div>
            <div class="name"></div>
            <div class="v2_6"><img style="width:110%;" src="<?php echo base_url(); ?>assets/tp_cetakpdf/images/v2_6.png"></div>
            <div class="v2_13"><img style="width:90%;" src="<?php echo base_url(); ?>assets/tp_cetakpdf/images/v2_15.png">
                <div class="v2_15"></div>
            </div>

            <div class="row">
                <span class="v2_16">SURAT IZIN MASUK/KELUAR/PULANG<img style="width:98%; padding-bottom:10px;" src="<?php echo base_url(); ?>assets/tp_cetakpdf/images/v2_37.png"></span>
                <span class="v2_18">Diberikan Kepada :</span>
                <span class="v2_28">Nama : <?php echo $b->nama ?></span>
                <span class="v2_21">Kelas : <?php echo $b->kelas ?></span>
                <span class="v2_22">Alasan : <?php echo $b->keterangan ?></span>
                <span class="v2_25">Diberikan Izin untuk Masuk/Keluar/Pulang pada Jam : <?php echo $b->jam ?></span>
                <div class="v2_37"></div>
                <span class="v2_26">Citeureup, <?php echo $b->tanggal ?></span>
                <span class="v2_27">Guru Piket,</span>
            </div>
            <?php  } ?> 
        </div>




</body>
<script type="text/javascript">
    window.print();
</script>

</html>