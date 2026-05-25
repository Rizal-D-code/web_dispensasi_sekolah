 <!-- Page wrapper  -->
 <!-- ============================================================== -->
 <div class="page-wrapper">
     <!-- ============================================================== -->
     <!-- Bread crumb and right sidebar toggle -->
     <!-- ============================================================== -->
     <div class="page-breadcrumb">
         <div class="row">
             <div class="col-5 align-self-center">
                 <h4 class="page-title">Dashboard</h4>
             </div>
             <div class="col-7 align-self-center">
                 <div class="d-flex align-items-center justify-content-end">
                     <nav aria-label="breadcrumb">
                         <ol class="breadcrumb">
                             <li class="breadcrumb-item">
                                 <a href="#">Home</a>
                             </li>
                             <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                         </ol>
                     </nav>
                 </div>
             </div>
         </div>
     </div>
     <!-- ============================================================== -->
     <!-- End Bread crumb and right sidebar toggle -->
     <!-- ============================================================== -->
     <!-- ============================================================== -->
     <!-- Container fluid  -->
     <!-- ============================================================== -->
     <div class="container-fluid">
         <div class="row">
             <!-- column -->
             <div class="col-6">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Pengajuan Surat </h4>
                     </div>
                     <div class="table-responsive">
                         <table class="table table-hover">
                             <thead>
                                 <tr>
                                     <th class="border-top-0">NAME</th>
                                     <th class="border-top-0">STATUS</th>
                                     <th class="border-top-0">DATE</th>

                                 </tr>
                             </thead>
                             <tbody>
                                 <?php
                                    $no = 1;
                                    foreach ($surat as $b) {
                                    ?>
                                     <tr>
                                         <td class="txt-oflo"><?php echo $b->nama ?></td>
                                         <td><span class="label label-success label-rounded"><?php echo $b->status ?></span> </td>
                                         <td class="txt-oflo"><?php echo $b->tanggal ?></td>
                                     </tr>
                                 <?php  } ?>
                             </tbody>
                         </table>
                     </div>
                 </div>
             </div>
         </div>
         <!-- ============================================================== -->
         <!-- Ravenue - page-view-bounce rate -->

     </div>
     <!-- ============================================================== -->
     <!-- End Container fluid  -->