 <!-- Page wrapper  -->
 <!-- ============================================================== -->
 <div class="page-wrapper">
     <!-- ============================================================== -->
     <!-- Bread crumb and right sidebar toggle -->
     <!-- ============================================================== -->
     <div class="page-breadcrumb bg-white">
         <div class="row align-items-center">
             <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                 <h4 class="page-title">Data Surat</h4>
             </div>
             <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                 <div class="d-md-flex">
                     <ol class="breadcrumb ms-auto">
                         <li><a href="#" class="fw-normal">Data Surat</a></li>
                     </ol>
                     <a href="https://www.wrappixel.com/templates/ampleadmin/" target="_blank"></a>
                 </div>
             </div>
         </div>
         <!-- /.col-lg-12 -->
     </div>
     <!-- ============================================================== -->
     <!-- End Bread crumb and right sidebar toggle -->
     <!-- ============================================================== -->
     <!-- ============================================================== -->
     <!-- Container fluid  -->
     <!-- ============================================================== -->
     <div class="container-fluid">
         <!-- ============================================================== -->
         <!-- Start Page Content -->
         <!-- ============================================================== -->
         <div class="row">
             <div class="col-sm-12">
                 <div class="white-box">
                     <div class="form-group mb-4">
                         <div class="col-sm-12">
                             <a href="<?php echo base_url(); ?>surat/tambah_surat" class="btn btn-success"><b>+</b> Ajukan Surat Izin</a>
                         </div>
                     </div>
                     <p class="text-muted">Data Transaksi Surat</p>
                     <div class="table-responsive">
                         <table class="table text-nowrap">
                             <thead>
                                 <tr>
                                     <th class="border-top-0">No</th>
                                     <th class="border-top-0">Nisn</th>
                                     <th class="border-top-0">Nama</th>
                                     <th class="border-top-0">Kelas</th>
                                     <th class="border-top-0">Tanggal</th>
                                     <th class="border-top-0">Jam</th>
                                     <th class="border-top-0">Keterangan</th>
                                     <th class="border-top-0">Status</th>
                                     <th class="border-top-0">Aksi</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 <?php
                                    $no = 1;
                                    foreach ($detail_surat as $b) {
                                    ?>
                                     <form action="<?php echo base_url() . 'surat/batal_izin/' . $b->id_surat ?>" method="post">
                                         <tr>
                                             <td><?php echo $no++; ?></td>
                                             <td><?php echo $b->nisn ?></td>
                                             <td><?php echo $b->nama ?></td>
                                             <td><?php echo $b->kelas ?></td>
                                             <td><?php echo $b->tanggal ?></td>
                                             <td><?php echo $b->jam ?></td>
                                             <td><?php echo $b->keterangan ?></td>
                                             <?php if ($b->status == 'Belum Disetujui') : ?>
                                                 <td><span class="label label-danger">Belum disetujui</span></td>
                                             <?php else : ?>
                                                 <td><span class="label label-primary">Disetujui</span></td>
                                             <?php endif; ?>
                                             <td><input type="submit" value="Batal Izin" class="label label-danger" onclick="return confirm('Yakin Ingin Membatalkan Pengajuan Surat Ini');"></td>
                                         </tr>
                                    </form>
                                 <?php  } ?>

                             </tbody>
                         </table>
                     </div>
                 </div>
             </div>
         </div>
     </div>
         <!-- ============================================================== -->
         <!-- End PAge Content -->