 <!-- Page wrapper  -->
 <!-- ============================================================== -->
 <div class="page-wrapper">
     <!-- ============================================================== -->
     <!-- Bread crumb and right sidebar toggle -->
     <!-- ============================================================== -->
     <div class="page-breadcrumb bg-white">
         <div class="row align-items-center">
             <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                 <h4 class="page-title">Pengajuan Surat</h4>
             </div>

         </div>
         <!-- /.col-lg-12 -->
     </div>
     <!-- ============================================================== -->
     <!-- End Bread crumb and right sidebar toggle -->
     <!-- ============================================================== -->

     <!-- Container fluid  -->
     <!-- ============================================================== -->
     <div class="container-fluid">
         <!-- ============================================================== -->
         <!-- Start Page Content -->
         <!-- ============================================================== -->
         <!-- Row -->
         <div class="row justify-content-center">
             <!-- Column -->

             <!-- Column -->
             <!-- Column -->
             <div class="col-lg-6 col-xlg-6 col-md-6">
                 <div class="card">
                     <div class="card-body">
                         <?php
                            $no = 1;
                            foreach ($user as $b) {
                            ?>
                             <form action="<?php echo base_url(); ?>surat/tambah_surat_act" class="form-horizontal style-form" method="post" enctype="multipart/form-data">
                                 <div class="form-group mb-4">
                                     <label class="col-md-12 p-0">Nama</label>
                                     <div class="col-md-12 border-bottom p-0">
                                         <input type="text" name="nama" value="<?php echo $b->nama ?>" class="form-control p-0 border-0" readonly>
                                     </div>
                                 </div>
                                 <div class="form-group mb-4">
                                     <label class="col-md-12 p-0">Nisn</label>
                                     <div class="col-md-12 border-bottom p-0">
                                         <input type="text" name="nisn" value="<?php echo $b->nisn ?>" class="form-control p-0 border-0" readonly>
                                     </div>
                                 </div>
                                 <div class="form-group mb-4">
                                     <label class="col-md-12 p-0">Tanggal</label>
                                     <div class="col-md-12 border-bottom p-0">
                                         <input type="date" name="tanggal" class="form-control p-0 border-0" required>
                                     </div>
                                 </div>

                                 <div class="form-group mb-4">
                                     <label for="example-email" class="col-md-12 p-0">Kelas</label>
                                     <div class="col-md-12 border-bottom p-0">
                                         <input type="text" name="kelas" value="<?php echo $b->kelas ?>" class="form-control p-0 border-0" readonly>
                                     </div>
                                 </div>
                                 <div class="form-group mb-4">
                                     <label class="col-md-12 p-0">Jam</label>
                                     <div class="col-md-12 border-bottom p-0">
                                         <input type="text" name="jam" placeholder="10.00-11.00" class="form-control p-0 border-0" required>
                                     </div>
                                 </div>
                                 <div class="form-group mb-4">
                                     <label class="col-md-12 p-0">Alasan Izin</label>
                                     <div class="col-md-12 border-bottom p-0">
                                         <textarea rows="5" name="keterangan" class="form-control p-0 border-0"></textarea>
                                     </div>
                                 </div>
                                 <div class="form-group mb-4">
                                     <div class="col-sm-12">
                                         <button class="btn btn-success">Submit</button>
                                     </div>
                                 </div>
                             </form>
                         <?php  } ?>
                     </div>
                 </div>
             </div>
         </div>
         <!-- Column -->
     </div>
     <!-- Row -->
     <!-- ============================================================== -->
     <!-- End PAge Content -->