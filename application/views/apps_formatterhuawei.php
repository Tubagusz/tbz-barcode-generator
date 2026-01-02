<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
      Formatter Input Data Huawei
    </div>
    <div class="card-body">
      <?php echo $this->session->flashdata('success'); ?>
      <form method="post" action="<?= site_url('huawei/formatter_tambah'); ?>">
        <div class="form-group">
          <label>Masukkan Data Mentah</label>
          <textarea name="raw_data" class="form-control" rows="6" required></textarea>
          <small class="text-muted">
            Contoh:<br>
            (S)SN:2150084756LDR3024095<br>
            (23S)MAC:F89522430102<br>
            (308)PON NO:48575443726192B3
          </small>
        </div>
        <button type="submit" class="btn btn-success btn-sm">Proses & Simpan</button>
      </form>
    </div>
  </div>
</div>
