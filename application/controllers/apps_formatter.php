<!-- Begin Page Content -->
<div class="container-fluid">

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold">
        Formatter Data ZTE
      </h6>
    </div>

    <div class="card-body">
      <?= $this->session->flashdata('alert'); ?>
      <form action="<?= site_url('apps/formatter_action') ?>" method="post">
        <div class="form-group">
          <label>Paste Data Mentah</label>
          <textarea name="raw_data" rows="8" class="form-control"
            placeholder="Contoh:
EN:EQJNQ4138349
SN:2150084756LDR3024095
MAC:F42D06BF811E

EN:EQJNQ4138350
SN:2150084756LDR3024096
MAC:F42D06BF811F"></textarea>
          <small class="form-text text-muted">
            Pisahkan setiap produk dengan satu baris kosong.
            MAC akan otomatis diformat ke format F4-2D-06-BF-81-1E.
          </small>
        </div>
        <button type="submit" class="btn btn-primary">Proses & Simpan</button>
      </form>
    </div>
  </div>

</div>
<!-- /.container-fluid -->
