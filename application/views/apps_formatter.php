<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Formatter Data</h6>
    </div>
    <div class="card-body">
      <form action="<?php echo site_url('apps/formatter_proses'); ?>" method="post">
        <div class="form-group">
          <label>Masukkan Data Mentah</label>
          <textarea name="raw_data" class="form-control" rows="6" placeholder="Contoh:
EN:EQJNQ4138349
SN:2150084756LDR3024095
MAC:F42D06BF811E"></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Proses & Simpan</button>
      </form>
    </div>
  </div>
</div>
