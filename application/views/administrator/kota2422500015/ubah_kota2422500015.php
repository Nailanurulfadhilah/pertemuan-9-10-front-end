<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Starter Page</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Starter Page</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Ubah Kota</h5>

                            <p class="card-text">
                                <form method="post">
                                    <div class="mb-3">
                                        <label for="nama_kota015" class="form-label">Nama kota</label>
                                        <input type="text" class="form-control" name="nama_kota015" id="nama_kota015" value="<?= $kota2422500015['nama_kota015'] ?>" aria-describedby="Nama kota">
                                    </div>
                                    <div class="form-group">
                                        <label for="jenis_kota015">Status</label>
                                            <select class="form-control" id="jenis_kota015" name="jenis_kota015">
                                                <?php if($edit['jenis_kota015']=='Kota') :?>
                                                    <option selected value="Kota">Kota</option>
                                                    <option value="Kabupaten">Kabupaten</option>
                                                    <?php else : ?>
                                                        <option value="Kota">Kota</option>
                                                        <option selected value="Kabupaten">Kabupaten</option>
                                                    <?php endif ?>
                                            </select>                           
                                    </div>
                                    <div class="mb-3">
                                        <label for="provinsi015" class="form-label">provinsi</label>
                                        <input type="text" class="form-control" name="provinsi015" id="provinsi015" value="<?= $kota2422500015['provinsi015'] ?>" aria-describedby="provinsi kota">
                                    </div>
                                    <div class="form-group">
                                        <label for="status015">Status</label>
                                            <select class="form-control" id="status015" name="status015">
                                                <?php if($edit['status015']=='Aktif') :?>
                                                    <option selected value="Aktif">Aktif</option>
                                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                                    <?php else : ?>
                                                        <option value="Aktif">Aktif</option>
                                                        <option selected value="Tidak Aktif">Tidak Aktif</option>
                                                    <?php endif ?>
                                            </select>                           
                                    </div>
                                    <button type="submit" class="btn btn-primary">Ubah</button>
                                    <a href="<?= base_url('administrator/Kota2422500015') ?>" class="btn btn-danger">Kembali</a>
                                </form>
                            </p>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-6 -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->