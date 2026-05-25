  <!-- Page wrapper  -->
  <!-- ============================================================== -->
  <div class="page-wrapper">
      <!-- ============================================================== -->
      <!-- Bread crumb and right sidebar toggle -->
      <!-- ============================================================== -->
      <div class="page-breadcrumb">
          <div class="row">
              <div class="col-5 align-self-center">
                  <h4 class="page-title">Data Surat</h4>
              </div>
              <div class="col-7 align-self-center">
                  <div class="d-flex align-items-center justify-content-end">
                      <nav aria-label="breadcrumb">
                          <ol class="breadcrumb">
                              <li class="breadcrumb-item">
                                  <a href="#">Home</a>
                              </li>
                              <li class="breadcrumb-item active" aria-current="page">Surat</li>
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
          <div class="col-12">
              <div class="card">
                  <div class="card-body">
                      <h4 class="card-title">Data Surat</h4>
                      <h6 class="card-subtitle">Persetujuan Surat</h6>
                  </div>
                  <div class="table-responsive">
                      <table class="table">
                          <thead class="table-light">
                              <tr>
                                  <th scope="col">No</th>
                                  <th scope="col">Nisn</th>
                                  <th scope="col">Nama</th>
                                  <th scope="col">Tanggal</th>
                                  <th scope="col">Kelas</th>
                                  <th scope="col">Jam</th>
                                  <th scope="col">Keterangan</th>
                                  <th scope="col">Status</th>
                                  <th scope="col">Aksi</th>

                              </tr>
                          </thead>
                          <tbody>
                              <?php
                                $no = 1;
                                foreach ($surat as $b) {
                                ?>

                                  <tr>
                                      <td><?php echo $no++; ?></td>

                                      <div hidden="" class="form-group">
                                          <input hidden="" type="text" class="form-control" name="id_surat" value="<?php echo $b->id_surat; ?>"><?php echo $b->id_surat; ?>
                                      </div>

                                      <td>
                                          <div hidden="" class="form-group">
                                              <input hidden="" type="text" class="form-control" name="nisn" value="<?php echo $b->nisn; ?>">
                                          </div><?php echo $b->nisn; ?>
                                      </td>


                                      <td>
                                          <div hidden="" class="form-group">
                                              <input hidden="" type="text" class="form-control" name="nama" value="<?php echo $b->nama; ?>">
                                          </div><?php echo $b->nama; ?>
                                      </td>

                                      <td>
                                          <div hidden="" class="form-group">
                                              <input hidden="" type="text" class="form-control" name="tanggal" value="<?php echo $b->tanggal; ?>">
                                          </div><?php echo $b->tanggal; ?>
                                      </td>

                                      <td>
                                          <div hidden="" class="form-group">
                                              <input hidden="" type="text" class="form-control" name="kelas" value="<?php echo $b->kelas; ?>">
                                          </div><?php echo $b->kelas; ?>
                                      </td>

                                      <td>
                                          <div hidden="" class="form-group">
                                              <input hidden="" type="text" class="form-control" name="jam" value="<?php echo $b->jam; ?>">
                                          </div><?php echo $b->jam; ?>
                                      </td>

                                      <td>
                                          <div hidden="" class="form-group">
                                              <input hidden="" type="text" class="form-control" name="keterangan" value="<?php echo $b->keterangan; ?>">
                                          </div><?php echo $b->keterangan; ?>
                                      </td>

                                      <!-- <td>
                                                <div hidden="" class="form-group">
                                                <input hidden="" type="text" class="form-control" name="status" value="Diterima"></div><span class="label label-success"><?php echo $b->status; ?></span>
                                            </td> -->

                                      <?php if ($b->status == 'Belum Disetujui') : ?>
                                          <td><span class="label label-danger">Belum disetujui</span></td>
                                      <?php else : ?>
                                          <td><span class="label label-success">Disetujui</span></td>
                                      <?php endif; ?>
                                      <td>
                                          <a href="<?= base_url('admin/hapus_surat/' . $b->id_surat); ?>" class="label label-danger">Hapus</a>
                                          <?php if ($b->status == 'Belum Disetujui') : ?>
                                              <a href="<?= base_url('admin/setuju?id=' . $b->id_surat); ?>" class="label label-success" onclick="return confirm('Yakin Ingin Menyetujui Surat Ini');">Setuju</a>
                                          <?php else : ?>
                                              <a href="<?= base_url('admin/batal?id=' . $b->id_surat); ?>" class="label label-warning"> Batal</a>
                                          <?php endif; ?>
                                          <a href="<?= base_url('admin/cetak_surat/' . $b->id_surat); ?>" class="label label-warning" style="color:black"><b>CETAK</b></a>

                                      </td>
                                  </tr>
                                  </form>
                              <?php  } ?>
                          </tbody>
                      </table>
                  </div>
              </div>
          </div>
      </div>
      <!-- ============================================================== -->
      <!-- End PAge Content -->
      <!-- ============================================================== -->