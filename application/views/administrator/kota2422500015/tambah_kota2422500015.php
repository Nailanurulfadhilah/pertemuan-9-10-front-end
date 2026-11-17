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
                            <h5 class="card-title">Tambah Kota</h5>
                            <p class="card-text">
                                <form method="post">
                                    <div class="mb-3">
                                        <label for="nama_kota015" class="form-label">Nama Kota</label>
                                        <input type="text" class="form-control" name="nama_kota015" id="nama_kota015" aria-describedby="Nama kota">
                                    </div>
                                    <div class="form-group">
                                    <label>Jenis Kota</label>
                                    <select class="form-control" name="jenis_kota015">
                                        <option value="">-- Pilih --</option>
                                        <option>Kota</option>
                                        <option>Kabupaten</option>
                                    </select>
                                    <?= form_error('jenis_kota015', '<div class="text-danger">', '</div>') ?>
                                </div>
                                    <div class="mb-3">
                                        <label for="provinsi015" class="form-label">Provinsi</label>
                                        <input type="text" class="form-control" name="provinsi015" id="provinsi015" aria-describedby="Nama kota">
                                    </div>
                                    <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status015">
                                        <option value="">-- Pilih --</option>
                                        <option>Aktif</option>
                                        <option>Tidak Aktif</option>
                                    </select>
                                    <?= form_error('status015', '<div class="text-danger">', '</div>') ?>
                                </div>
                                    <button type="submit" class="btn btn-primary">Tambah</button>
                                    <a href="<?= base_url('administrator/kota2422500015') ?>" class="btn btn-danger">Kembali</a>
                                </form>
                            </p>
                        </div>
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