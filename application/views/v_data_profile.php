 <!-- Page wrapper  -->
 <!-- ============================================================== -->
 <div class="page-wrapper">
     <!-- ============================================================== -->
     <!-- Bread crumb and right sidebar toggle -->
     <!-- ============================================================== -->
     <div class="page-breadcrumb bg-white">
         <div class="row align-items-center">
             <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                 <h4 class="page-title">Edit Profile</h4>
             </div>
             <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                 <div class="d-md-flex">
                     <ol class="breadcrumb ms-auto">
                         <li><a href="#" class="fw-normal">Profile</a></li>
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
         <!-- Row -->
         <div class="row">
             <!-- Column -->
             <div class="col-lg-4 col-xlg-3 col-md-12">
                 <div class="white-box">
                     <div class="user-bg"> <img width="100%" alt="user" src="<?php echo base_url(); ?>assets/tp_user/plugins/images/large/img1.jpg">
                         <div class="overlay-box">
                             <?php if ($this->session->userdata('id_user')) { ?>
                                 <div class="user-content">
                                     <a href="javascript:void(0)"><img src="<?php echo base_url(); ?>assets/tp_user/plugins/images/users/genu.jpg" class="thumb-lg img-circle" alt="img"></a>
                                     <h4 class="text-white mt-2">User Name</h4>
                                     <h5 class="text-white mt-2"><?= $this->session->userdata('username') ?></h5>
                                 </div>
                             <?php } else { ?>
                             <?php
                                } ?>
                         </div>
                     </div>

                 </div>
             </div>
             <!-- Column -->
             <!-- Column -->


             <div class="col-lg-8 col-xlg-9 col-md-12">
                 <div class="card">
                     <div class="card-body">


                         <?php foreach ($tbl_user as $t) { ?>

                             <div class="form-group mb-4">
                                 <label class="col-md-12 p-0">Nama</label>
                                 <div class="col-md-3 border-bottom p-0">
                                 <h6 class="text-BLACK mt-2"><?php echo $t->nama; ?></h6>
                                 </div>
                             </div>


                             <div class="form-group mb-4">
                                 <label class="col-md-16 p-0">Nisn</label>
                                 <div class="col-md-3 border-bottom p-0">
                                 <h6 class="text-BLACK mt-2"><?php echo $t->nisn; ?></h6>
                                 </div>
                             </div>

                             <div class="form-group mb-4">
                                 <div class="col-sm-12">
                                     <a class="btn btn-success" href="<?php echo base_url() . 'profile/edit_profile/' . $t->id_user; ?>" style="width: 50%;">Edit Profile</a>
                                 </div>
                             </div>
                     </div>

                 <?php  } ?>
                 </div>
             </div>


             <!-- Column -->
         </div>
     </div>
     <!-- Row -->
     <!-- ============================================================== -->
     <!-- End PAge Content -->