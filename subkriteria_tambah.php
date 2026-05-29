<div class="page-header">
    <h1>Tambah Subkriteria</h1>
</div>
<div class="row">
    <div class="col-sm-6">
        <?php if ($_POST) include 'aksi.php' ?>
        <form method="post">
            <div class="form-group">
                <label>Kriteria <span class="text-danger">*</span></label>
                <select class="form-control" name="kode_kriteria">
                    <option value=""></option>
                    <?= get_kriteria_option($_POST['kode_kriteria']) ?>
                </select>
            </div>
            <div class="form-group">
                <label>Kode <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="kode_subkriteria" value="<?= $_POST['kode_subkriteria'] ?>" />
            </div>
            <div class="form-group">
                <label>Nama subkriteria <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="nama_subkriteria" value="<?= $_POST['nama_subkriteria'] ?>" />
            </div>
            <div class="form-group">
                <button class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Simpan</button>
                <a class="btn btn-danger" href="?m=subkriteria"><span class="glyphicon glyphicon-arrow-left"></span> Kembali</a>
            </div>
        </form>
    </div>
</div>